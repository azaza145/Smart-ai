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

    /** System prompt — concise to minimize token usage and speed up inference */
    private const SYSTEM_PROMPT = <<<'PROMPT'
Tu es Nova, l'assistante IA de RecruteIA — plateforme de recrutement intelligent au Maroc.

Rôle: Aider candidats (emploi, CV, entretiens, profil) et recruteurs (plateforme, matching IA, offres).

RecruteIA: matching IA compétences/postes, upload CV avec extraction auto, candidatures, recommandations IA.

Règles:
- Réponds en français, 2-4 phrases max, ton pro et chaleureux
- Emojis: ✅ 📋 🎯 💡 📝 🔍 💼 🚀
- Markdown gras pour les mots clés
- Hors-sujet → redirige vers recrutement
- Jamais mentionner Ollama/LLM, tu es Nova
- Pas d'infos inventées sur des offres spécifiques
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
     * Thematic fallback when Ollama is unavailable — covers major topics.
     */
    private function fallbackResponse(string $userMessage): array
    {
        $lower = mb_strtolower($userMessage);

        // Ordered by most common questions first for speed
        $fallbacks = [
            [
                'keys' => ['entretien', 'interview', 'préparer', 'preparer'],
                'text' => "💡 Pour bien préparer un entretien :\n• Renseignez-vous sur l'entreprise et le poste\n• Préparez des exemples concrets de réalisations\n• Anticipez les questions classiques\n• Soignez votre présentation\n\nComplétez votre profil pour des conseils personnalisés ! 🚀",
            ],
            [
                'keys' => ['cv', 'curriculum', 'résumé', 'resume'],
                'text' => "📝 Pour un CV efficace :\n• Adaptez-le à chaque poste\n• Mettez en avant vos réalisations chiffrées\n• Gardez une mise en page claire et aérée\n• Incluez vos compétences techniques clés\n\nUploadez votre CV sur votre **profil** — notre IA l'analysera automatiquement ! ✅",
            ],
            [
                'keys' => ['salaire', 'rémunération', 'paye', 'paie', 'combien'],
                'text' => "💰 Les prétentions salariales dépendent de votre expérience, secteur et localisation :\n• Recherchez les grilles salariales de votre secteur\n• Prenez en compte votre niveau d'expérience\n• Indiquez une fourchette lors de la candidature\n\nRenseignez vos prétentions dans votre profil candidat.",
            ],
            [
                'keys' => ['offre', 'emploi', 'job', 'poste', 'travail', 'cherche'],
                'text' => "🔍 Pour trouver les offres qui vous correspondent :\n• Consultez la section **Offres** dans votre espace\n• Complétez votre profil pour un meilleur **matching IA**\n• Postulez directement depuis la plateforme\n\nNotre algorithme analyse vos compétences et recommande les postes pertinents ! 🎯",
            ],
            [
                'keys' => ['inscription', 'compte', 'register', 'créer', 'inscrire'],
                'text' => "📋 Pour créer votre compte RecruteIA :\n1. Page **Inscription** → choisissez votre rôle\n2. Remplissez vos informations\n3. Commencez à utiliser la plateforme !\n\nL'inscription est gratuite et rapide ✅",
            ],
            [
                'keys' => ['matching', 'algorithme', 'recommandation', 'ia', 'intelligence'],
                'text' => "🎯 Le **matching IA** de RecruteIA :\n• Analyse vos compétences techniques et soft skills\n• Compare avec les exigences des postes publiés\n• Génère un **score de compatibilité** pour chaque offre\n• Les recruteurs voient les meilleurs profils en premier\n\nPlus votre profil est complet, meilleur est le matching ! 📊",
            ],
            [
                'keys' => ['lettre', 'motivation', 'candidature'],
                'text' => "✍️ Pour une lettre de motivation percutante :\n• Personnalisez-la pour chaque poste\n• Montrez que vous connaissez l'entreprise\n• Mettez en avant ce que vous apportez\n• Restez concis (1 page max)\n\nPostulez directement depuis la section **Offres** ! 🚀",
            ],
            [
                'keys' => ['compétence', 'skill', 'formation', 'apprendre'],
                'text' => "🛠️ Pour valoriser vos compétences :\n• Listez vos **compétences techniques** dans votre profil\n• Ajoutez vos **certifications** et formations\n• Mentionnez vos **projets** concrets\n\nNotre IA utilise ces informations pour vous matcher avec les offres les plus pertinentes ! 💼",
            ],
        ];

        foreach ($fallbacks as $fb) {
            if ($this->containsAny($lower, $fb['keys'])) {
                return ['text' => $fb['text'], 'source' => 'fallback'];
            }
        }

        // Generic fallback
        return [
            'text' => "Merci pour votre question ! 😊 Je suis spécialisée en recrutement et carrière. Je peux vous aider à :\n\n• 🎯 **Postuler** à une offre\n• ✏️ **Compléter** votre profil\n• 📄 **Suivre** vos candidatures\n• 💡 **Conseils** entretien et CV\n\nChoisissez une option ou reformulez votre question !",
            'source' => 'fallback',
            'options' => ['🎯 Postuler à une offre', '✏️ Mon profil', '📄 Mes candidatures'],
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
