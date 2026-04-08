<?php

namespace App\Controllers;

use App\Services\NovaService;

/**
 * ChatbotController — JSON API for the Nova chatbot.
 *
 * POST /api/chatbot/message   { "message": "..." }  →  { "text": "...", "options": [...] }
 * POST /api/chatbot/reset                            →  { "ok": true }
 * GET  /api/chatbot/welcome                          →  { "text": "...", "options": [...] }
 */
class ChatbotController
{
    private NovaService $nova;

    public function __construct()
    {
        $this->nova = new NovaService();
    }

    /**
     * Handle a user message.
     */
    public function message(): void
    {
        $this->jsonHeaders();

        $body = json_decode(file_get_contents('php://input'), true);
        $message = trim($body['message'] ?? '');

        if ($message === '') {
            $this->json(['error' => 'Message vide.'], 400);
            return;
        }

        $reply = $this->nova->handle($message);

        // If profile data was collected, optionally save to DB
        if (!empty($reply['profile'])) {
            $this->saveProfileToSession($reply['profile']);
        }

        $this->json($this->formatReply($reply));
    }

    /**
     * Return the welcome greeting.
     */
    public function welcome(): void
    {
        $this->jsonHeaders();
        $this->nova->reset(); // Fresh start
        $reply = $this->nova->handle(''); // triggers welcome
        $this->json($this->formatReply($reply));
    }

    /**
     * Reset the conversation.
     */
    public function reset(): void
    {
        $this->jsonHeaders();
        $this->nova->reset();
        $this->json(['ok' => true]);
    }

    /* ─── Helpers ─── */

    private function formatReply(array $reply): array
    {
        $result = ['text' => $reply['text']];
        if (!empty($reply['options'])) {
            $result['options'] = array_values(array_filter($reply['options']));
        }
        if (!empty($reply['profile'])) {
            $result['profile'] = $reply['profile'];
        }
        return $result;
    }

    private function saveProfileToSession(array $profile): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['nova_collected_profile'] = $profile;
    }

    private function jsonHeaders(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
    }

    private function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
