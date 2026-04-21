<?php

namespace App\Services;

use App\Services\Ollama\OllamaChatService;

/**
 * NovaService — Conversation engine for the Nova recruitment chatbot.
 *
 * Refactored to act as a purely conversational LLM bot via Ollama,
 * behaving "like ChatGPT" rather than a rigid state machine.
 */
class NovaService
{
    private ?OllamaChatService $ollamaChat = null;

    /**
     * Process an incoming user message and return Nova's reply.
     *
     * @return array{text: string, options?: string[], profile?: array}
     */
    public function handle(string $userMessage): array
    {
        $this->ensureSession();
        $msg = trim($userMessage);

        if ($msg === '') {
            return $this->welcomeMessage();
        }

        return $this->askOllama($msg);
    }

    /**
     * Reset the conversation.
     */
    public function reset(): void
    {
        $this->ensureSession();
        unset($_SESSION['nova']);
        // Clear Ollama chat history
        $this->getOllamaChat()->clearHistory();
    }

    /**
     * Return the welcome message (used for initial load).
     */
    public function welcomeMessage(): array
    {
        return [
            'text' => "Bonjour ! 👋 Je suis **Nova**, l'assistante IA de RecruteIA.\nJe suis là pour vous aider dans vos démarches de recrutement, vous conseiller, ou discuter de votre carrière. Comment puis-je vous aider aujourd'hui ?",
            'options' => [
                '🎯 Chercher une offre',
                '✏️ Conseils CV',
                '❓ Préparer un entretien',
            ],
        ];
    }

    private function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Get (or create) the OllamaChatService instance.
     */
    private function getOllamaChat(): OllamaChatService
    {
        if ($this->ollamaChat === null) {
            $this->ollamaChat = new OllamaChatService();
        }
        return $this->ollamaChat;
    }

    /**
     * Send a user message to Ollama and return a formatted reply.
     */
    private function askOllama(string $msg): array
    {
        $result = $this->getOllamaChat()->ask($msg, []);

        return [
            'text' => $result['text'],
            'options' => $result['options'] ?? [],
        ];
    }
}
