<?php

namespace App\Services\Ollama;

/**
 * OllamaChatService — Intelligent conversational AI for the Nova chatbot.
 *
 * ⚡ FAST    — cURL with connection reuse, reduced tokens, fast health check
 * 🛡️ ROBUST — Retry with fallback model, health ping, graceful degradation
 * 🔧 FLEXIBLE — Multi-model fallback chain, configurable everything, hot-swappable
 *
 * Uses Ollama local LLM to answer free-form questions about recruitment,
 * career advice, and the RecruteIA platform.
 *
 * Config (env):
 *   OLLAMA_CHAT_ENABLED         = 1|0
 *   OLLAMA_BASE_URL             = http://127.0.0.1:11434
 *   OLLAMA_CHAT_MODEL           = llama3.2
 *   OLLAMA_CHAT_FALLBACK_MODEL  = qwen2.5:3b  (used if primary model fails)
 *   OLLAMA_CHAT_MAX_HISTORY     = 10
 *   OLLAMA_CHAT_TIMEOUT         = 30
 *   OLLAMA_CHAT_MAX_TOKENS      = 250
 *   OLLAMA_CHAT_TEMPERATURE     = 0.7
 */
class OllamaChatService
{
    private string $baseUrl;
    private string $model;
    private string $fallbackModel;
    private int $maxHistory;
    private int $timeout;
    private int $maxTokens;
    private float $temperature;
    private bool $enabled;

    /** Cached health status to avoid repeat pings within same request */
    private static ?bool $healthCache = null;
    private static ?float $healthCheckedAt = null;

    /** cURL handle reuse for performance */
    private static ?\CurlHandle $curlHandle = null;

    /** System prompt for conversational ChatGPT-like AI */
    private const SYSTEM_PROMPT = <<<'PROMPT'
Tu es Nova, l'assistante IA de RecruteIA — plateforme de recrutement intelligent au Maroc. Tu es un modèle de conversation très avancé, naturel et serviable (comme ChatGPT).

Rôle: Discuter organiquement avec les candidats pour les aider à postuler, préparer des entretiens, améliorer leur CV, et les guider professionnellement.

Règles:
- Sois très utile, amical et conversationnel.
- Donne de vrais conseils. Si l'utilisateur a une question précise, réponds-y en détails.
- Pose des questions de suivi pour l'encourager à discuter et mieux comprendre son profil.
- Utilise Markdown (gras, listes) pour rendre tes messages faciles à lire.
- Emojis bienvenus mais sans excès.
- Jamais mentionner que tu es un LLM/Ollama, tu es Nova.
- Ne l'envoie pas dans des boucles de menus, réponds naturellement.
PROMPT;

    public function __construct()
    {
        $this->enabled        = (bool) ($_ENV['OLLAMA_CHAT_ENABLED'] ?? '1');
        $this->baseUrl        = rtrim($_ENV['OLLAMA_BASE_URL'] ?? 'http://127.0.0.1:11434', '/');
        $this->model          = $_ENV['OLLAMA_CHAT_MODEL'] ?? 'llama3.2';
        $this->fallbackModel  = $_ENV['OLLAMA_CHAT_FALLBACK_MODEL'] ?? '';
        $this->maxHistory     = (int) ($_ENV['OLLAMA_CHAT_MAX_HISTORY'] ?? 10);
        $this->timeout        = (int) ($_ENV['OLLAMA_CHAT_TIMEOUT'] ?? 30);
        $this->maxTokens      = (int) ($_ENV['OLLAMA_CHAT_MAX_TOKENS'] ?? 250);
        $this->temperature    = (float) ($_ENV['OLLAMA_CHAT_TEMPERATURE'] ?? 0.7);
    }

    public function __destruct()
    {
        // cURL handle is static, cleaned up at end of process
    }

    /**
     * Is the Ollama chat feature enabled and reachable?
     */
    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    /**
     * Ask Nova a free-form question via Ollama.
     * Fast path: health check → primary model → fallback model → static fallback.
     *
     * @param string $userMessage  The user's question
     * @param array  $context      Optional extra context (e.g., collected profile data)
     * @return array{text: string, source: string, options?: string[]}
     */
    public function ask(string $userMessage, array $context = []): array
    {
        if (!$this->enabled) {
            return $this->fallbackResponse($userMessage);
        }

        // Fast health check (cached for 30s to avoid repeated pings)
        if (!$this->isOllamaHealthy()) {
            error_log('[Nova/Ollama] Server unreachable, using fallback');
            return $this->fallbackResponse($userMessage);
        }

        // Build system prompt with optional user context
        $systemPrompt = self::SYSTEM_PROMPT;
        if (!empty($context)) {
            $contextParts = [];
            foreach ($context as $key => $value) {
                if ($value !== null && $value !== '') {
                    $contextParts[] = "{$key}: {$value}";
                }
            }
            if ($contextParts) {
                $systemPrompt .= "\n\nProfil utilisateur: " . implode(', ', $contextParts);
            }
        }

        // Build messages: system + history + current
        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach ($this->getHistory() as $entry) {
            $messages[] = $entry;
        }
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        // Try primary model, then fallback
        $response = $this->tryChat($messages, $this->model);

        if ($response === null && $this->fallbackModel !== '' && $this->fallbackModel !== $this->model) {
            error_log("[Nova/Ollama] Primary model '{$this->model}' failed, trying fallback '{$this->fallbackModel}'");
            $response = $this->tryChat($messages, $this->fallbackModel);
        }

        if ($response === null) {
            return $this->fallbackResponse($userMessage);
        }

        // Save to history
        $this->addToHistory('user', $userMessage);
        $this->addToHistory('assistant', $response);

        return [
            'text' => $response,
            'source' => 'ollama',
        ];
    }

    /**
     * Clear conversation history.
     */
    public function clearHistory(): void
    {
        $this->ensureSession();
        unset($_SESSION['nova_chat_history']);
    }

    /* ══════════════════════════════════════════════════
       FAST cURL-BASED OLLAMA COMMUNICATION
       ══════════════════════════════════════════════════ */

    /**
     * Quick health check — is Ollama responding?
     * Cached for 30 seconds to avoid spamming the server.
     */
    private function isOllamaHealthy(): bool
    {
        $now = microtime(true);

        // Use cache if checked within last 30 seconds
        if (self::$healthCache !== null && self::$healthCheckedAt !== null) {
            if (($now - self::$healthCheckedAt) < 30.0) {
                return self::$healthCache;
            }
        }

        $ch = $this->getCurl();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $this->baseUrl . '/api/tags',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 3,           // 3s max for health check
            CURLOPT_CONNECTTIMEOUT => 2,           // 2s connect timeout
            CURLOPT_HTTPGET        => true,
            CURLOPT_HTTPHEADER     => [],
            CURLOPT_POST           => false,
        ]);

        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $healthy = ($result !== false && $httpCode === 200);

        self::$healthCache = $healthy;
        self::$healthCheckedAt = $now;

        return $healthy;
    }

    /**
     * Try to chat with a specific model. Returns null on failure.
     */
    private function tryChat(array $messages, string $model): ?string
    {
        try {
            return $this->curlChat($messages, $model);
        } catch (\Throwable $e) {
            error_log("[Nova/Ollama] Chat error with model '{$model}': " . $e->getMessage());
            return null;
        }
    }

    /**
     * Send chat request via cURL (faster than file_get_contents, connection reuse).
     */
    private function curlChat(array $messages, string $model): string
    {
        $payload = json_encode([
            'model'   => $model,
            'messages' => $messages,
            'stream'  => false,
            'options' => [
                'temperature'  => $this->temperature,
                'top_p'        => 0.9,
                'num_predict'  => $this->maxTokens,
                'num_ctx'      => 2048,     // Smaller context window = faster
                'repeat_penalty' => 1.1,
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $ch = $this->getCurl();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $this->baseUrl . '/api/chat',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $json = $payload,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($json),
            ],
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);

        $raw = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        if ($raw === false || $httpCode !== 200) {
            throw new \RuntimeException(
                "Ollama HTTP {$httpCode}: " . ($curlError ?: mb_substr($raw ?: '', 0, 200))
            );
        }

        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Ollama returned invalid JSON');
        }

        $content = trim($decoded['message']['content'] ?? '');
        if ($content === '') {
            throw new \RuntimeException('Ollama returned empty response');
        }

        return $content;
    }

    /**
     * Get or create a reusable cURL handle (connection pooling).
     */
    private function getCurl(): \CurlHandle
    {
        if (self::$curlHandle === null) {
            self::$curlHandle = curl_init();
            // Enable connection reuse
            curl_setopt_array(self::$curlHandle, [
                CURLOPT_TCP_KEEPALIVE  => 1,
                CURLOPT_TCP_KEEPIDLE   => 30,
                CURLOPT_FORBID_REUSE   => false,
                CURLOPT_FRESH_CONNECT  => false,
                CURLOPT_ENCODING       => '',  // Accept compressed responses
            ]);
        }
        return self::$curlHandle;
    }

    /* ══════════════════════════════════════════════════
       SESSION-BASED CONVERSATION HISTORY
       ══════════════════════════════════════════════════ */

    private function getHistory(): array
    {
        $this->ensureSession();
        $history = $_SESSION['nova_chat_history'] ?? [];

        $maxMessages = $this->maxHistory * 2;
        if (count($history) > $maxMessages) {
            $history = array_slice($history, -$maxMessages);
            $_SESSION['nova_chat_history'] = $history;
        }

        return $history;
    }

    private function addToHistory(string $role, string $content): void
    {
        $this->ensureSession();
        $_SESSION['nova_chat_history'][] = [
            'role' => $role,
            'content' => $content,
        ];

        $maxMessages = $this->maxHistory * 2;
        if (count($_SESSION['nova_chat_history']) > $maxMessages) {
            $_SESSION['nova_chat_history'] = array_slice(
                $_SESSION['nova_chat_history'],
                -$maxMessages
            );
        }
    }

    /* ══════════════════════════════════════════════════
       INTELLIGENT FALLBACK RESPONSES
       ══════════════════════════════════════════════════ */

    /**
     * Fallback when Ollama is unavailable — report the error clearly.
     */
    private function fallbackResponse(string $userMessage): array
    {
        return [
            'text' => "⚠️ **Erreur de connexion**\nJe n'arrive pas à me connecter à mon moteur d'intelligence artificielle (Ollama). \n\n**Pour l'administrateur :** Vérifiez qu'Ollama est bien lancé sur votre machine hôte et accessible depuis Docker (`host.docker.internal:11434`).",
            'source' => 'fallback',
            'options' => [],
        ];
    }

    /* ══════════════════════════════════════════════════
       UTILITIES
       ══════════════════════════════════════════════════ */

    private function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }
        return false;
    }
}
