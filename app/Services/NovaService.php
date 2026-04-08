<?php

namespace App\Services;

use App\Services\Ollama\OllamaChatService;

/**
 * NovaService — Conversation engine for the Nova recruitment chatbot.
 *
 * Implements a state-machine approach:
 *   welcome → intent → collecting fields → orientation → confirmation
 *   + free-form Q&A powered by Ollama local LLM
 *
 * All conversation state is stored in $_SESSION['nova'].
 */
class NovaService
{
    /* ─── Ordered fields to collect ─── */
    private const FIELDS = [
        'prenom'                   => ['q' => 'Pour commencer, quel est votre prénom ?', 'required' => true],
        'nom'                      => ['q' => 'Et votre nom de famille ?', 'required' => true],
        'email'                    => ['q' => 'Quelle est votre adresse e-mail ? (elle servira d\'identifiant)', 'required' => true, 'validate' => 'email'],
        'telephone'                => ['q' => 'Un numéro de téléphone ? (optionnel — tapez "passer" pour ignorer)', 'required' => false],
        'ville'                    => ['q' => 'Dans quelle ville résidez-vous ?', 'required' => true],
        'age'                      => ['q' => 'Quel est votre âge ? (optionnel — tapez "passer" pour ignorer)', 'required' => false, 'validate' => 'int'],
        'education_niveau'         => ['q' => 'Quel est votre niveau d\'études ?', 'required' => true, 'options' => ['Bac', 'Bac+2', 'Bac+3', 'Bac+5', 'Ingénieur', 'Doctorat', 'Autre']],
        'diplome'                  => ['q' => 'Quel est l\'intitulé exact de votre diplôme ?', 'required' => false],
        'universite'               => ['q' => 'De quel établissement / école ?', 'required' => false],
        'annee_diplome'            => ['q' => 'En quelle année avez-vous obtenu ce diplôme ?', 'required' => false, 'validate' => 'year'],
        'poste_actuel'             => ['q' => 'Quel poste occupez-vous actuellement ou recherchez-vous ?', 'required' => true],
        'entreprise_actuelle'      => ['q' => 'Dans quelle entreprise êtes-vous actuellement ? (tapez "passer" si vous n\'êtes pas en poste)', 'required' => false],
        'experience_annees'        => ['q' => 'Combien d\'années d\'expérience avez-vous ?', 'required' => true, 'validate' => 'int'],
        'experience_detail_raw'    => ['q' => 'Pouvez-vous résumer brièvement vos expériences passées ?', 'required' => false],
        'competences_techniques_raw' => ['q' => 'Quelles sont vos compétences techniques ? (langages, frameworks, outils — séparés par des virgules)', 'required' => true],
        'competences_langues_raw'  => ['q' => 'Quelles langues parlez-vous ? (ex : Arabe, Français, Anglais)', 'required' => false],
        'langues_niveau_raw'       => ['q' => 'Et les niveaux correspondants ? (ex : Maternel, Courant, Intermédiaire)', 'required' => false],
        'certifications_raw'       => ['q' => 'Avez-vous des certifications ? (optionnel — tapez "passer")', 'required' => false],
        'projets_raw'              => ['q' => 'Des projets notables à mentionner ? (optionnel — tapez "passer")', 'required' => false],
        'disponibilite'            => ['q' => 'Quelle est votre disponibilité ?', 'required' => true, 'options' => ['Immédiate', 'Sous 1 mois', 'Sous 3 mois', 'Autre']],
        'pretention_salaire'       => ['q' => 'Avez-vous une prétention salariale indicative ? (optionnel — tapez "passer")', 'required' => false],
        'type_contrat'             => ['q' => 'Quel(s) type(s) de contrat vous intéressent ?', 'required' => false, 'options' => ['CDI', 'CDD', 'Stage', 'Alternance', 'Freelance', 'Intérim', 'Contrat pro', 'Apprentissage', 'Saisonnier', 'Portage', 'Autre']],
    ];

    /* ─── Conversation states ─── */
    private const STATE_WELCOME     = 'welcome';
    private const STATE_INTENT      = 'intent';
    private const STATE_COLLECTING  = 'collecting';
    private const STATE_ORIENTATION = 'orientation';
    private const STATE_CONFIRMED   = 'confirmed';
    private const STATE_FREEQA      = 'freeqa';

    /** Lazy-loaded Ollama chat service */
    private ?OllamaChatService $ollamaChat = null;

    /* ─────────────────────────────────── */
    /*             PUBLIC API              */
    /* ─────────────────────────────────── */

    /**
     * Process an incoming user message and return Nova's reply.
     *
     * @return array{text: string, options?: string[], profile?: array}
     */
    public function handle(string $userMessage): array
    {
        $this->ensureSession();
        $msg = trim($userMessage);

        $state = $_SESSION['nova']['state'] ?? self::STATE_WELCOME;

        return match ($state) {
            self::STATE_WELCOME     => $this->handleWelcome(),
            self::STATE_INTENT      => $this->handleIntent($msg),
            self::STATE_COLLECTING  => $this->handleCollecting($msg),
            self::STATE_ORIENTATION => $this->handleOrientation($msg),
            self::STATE_CONFIRMED   => $this->handlePostConfirm($msg),
            self::STATE_FREEQA      => $this->handleFreeQA($msg),
            default                 => $this->handleWelcome(),
        };
    }

    /**
     * Reset the conversation.
     */
    public function reset(): void
    {
        $this->ensureSession();
        unset($_SESSION['nova']);
        // Also clear Ollama chat history
        $this->getOllamaChat()->clearHistory();
    }

    /**
     * Return the welcome message (used for initial load).
     */
    public function welcomeMessage(): array
    {
        return [
            'text' => "Bonjour ! 👋 Je suis **Nova**, l'assistante recrutement IA de RecruteIA.\nComment puis-je vous aider aujourd'hui ?",
            'options' => [
                '🎯 Postuler à une offre',
                '✏️ Mettre à jour mon profil',
                '📄 Voir mes candidatures',
                '❓ Poser une question',
            ],
        ];
    }

    /* ─────────────────────────────────── */
    /*          STATE HANDLERS            */
    /* ─────────────────────────────────── */

    private function handleWelcome(): array
    {
        $_SESSION['nova'] = [
            'state' => self::STATE_INTENT,
            'data'  => [],
            'field_index' => 0,
        ];

        return $this->welcomeMessage();
    }

    private function handleIntent(string $msg): array
    {
        $lower = mb_strtolower($msg);

        // Postuler / nouvelle candidature
        if ($this->matchesAny($lower, ['postuler', 'offre', 'candidature', 'emploi', 'job', 'cherche', 'recherche', 'poste', 'travailler', '🎯', 'postuler à une offre'])) {
            $_SESSION['nova']['state'] = self::STATE_COLLECTING;
            $_SESSION['nova']['field_index'] = 0;
            $firstField = array_values(self::FIELDS)[0];
            return [
                'text' => "Parfait ! 🚀 Je vais vous aider à construire votre profil pour le matching IA.\nJe vais vous poser quelques questions, une à la fois.\n\n" . $firstField['q'],
                'options' => $firstField['options'] ?? null,
            ];
        }

        // Mettre à jour profil
        if ($this->matchesAny($lower, ['profil', 'mettre à jour', 'modifier', 'éditer', 'mise à jour', '✏️', 'compléter'])) {
            $_SESSION['nova']['state'] = self::STATE_COLLECTING;
            $_SESSION['nova']['field_index'] = 0;
            $firstField = array_values(self::FIELDS)[0];
            return [
                'text' => "Bien sûr ! Mettons votre profil à jour. Je vais parcourir les informations nécessaires.\n\n" . $firstField['q'],
                'options' => $firstField['options'] ?? null,
            ];
        }

        // Statut candidature
        if ($this->matchesAny($lower, ['statut', 'candidatures', 'suivi', 'application', '📄', 'voir mes'])) {
            return [
                'text' => "Pour consulter le statut de vos candidatures, rendez-vous sur votre espace **Mes candidatures**.\n\nVos statuts possibles :\n• **Soumise** — en attente\n• **En examen** — un recruteur l'étudie\n• **Entretien** — programmé\n• **Acceptée / Refusée**",
                'options' => ['🎯 Postuler à une offre', '✏️ Modifier mon profil'],
            ];
        }

        // Question générale → mode IA libre
        if ($this->matchesAny($lower, ['question', '❓', 'aide', 'help', 'poser une question'])) {
            $_SESSION['nova']['state'] = self::STATE_FREEQA;
            return [
                'text' => "Bien sûr ! 😊 Je suis prête à répondre à toutes vos questions sur le recrutement, la carrière ou la plateforme RecruteIA.\n\nPosez-moi votre question !",
                'options' => ['💡 Conseils entretien', '📝 Conseils CV', '🔍 Comment fonctionne le matching IA ?', '🔙 Retour au menu'],
            ];
        }

        // Default — use Ollama AI to understand the message
        return $this->askOllama($msg);
    }

    private function handleCollecting(string $msg): array
    {
        $fieldKeys   = array_keys(self::FIELDS);
        $fieldValues = array_values(self::FIELDS);
        $idx         = $_SESSION['nova']['field_index'] ?? 0;
        $currentKey  = $fieldKeys[$idx];
        $currentDef  = $fieldValues[$idx];

        // Allow skip for optional fields
        $lower = mb_strtolower($msg);
        $isSkip = $this->matchesAny($lower, ['passer', 'skip', 'ignorer', 'non', 'pas de', 'aucun', 'aucune', 'rien', '-']);

        if ($isSkip && !($currentDef['required'] ?? false)) {
            // Skip this field
            $_SESSION['nova']['data'][$currentKey] = null;
        } else {
            // Validate
            $validated = $this->validateField($currentKey, $currentDef, $msg);
            if ($validated === false) {
                $errorMsg = $this->validationError($currentDef);
                return ['text' => $errorMsg, 'options' => $currentDef['options'] ?? null];
            }
            $_SESSION['nova']['data'][$currentKey] = $validated;
        }

        // Move to next field
        $nextIdx = $idx + 1;

        // Skip langues_niveau_raw if no languages were given
        if ($nextIdx < count($fieldKeys)) {
            $nextKey = $fieldKeys[$nextIdx];
            if ($nextKey === 'langues_niveau_raw' && empty($_SESSION['nova']['data']['competences_langues_raw'])) {
                $nextIdx++;
            }
        }

        if ($nextIdx >= count($fieldKeys)) {
            // All fields collected → orientation
            return $this->moveToOrientation();
        }

        $_SESSION['nova']['field_index'] = $nextIdx;
        $nextDef = $fieldValues[$nextIdx];

        // Build confirmation of what was collected + next question
        $confirmText = $this->confirmationSnippet($currentKey, $_SESSION['nova']['data'][$currentKey]);

        return [
            'text' => $confirmText . "\n\n" . $nextDef['q'],
            'options' => $nextDef['options'] ?? null,
        ];
    }

    private function handleOrientation(string $msg): array
    {
        $_SESSION['nova']['state'] = self::STATE_CONFIRMED;

        // Build the full profile summary
        $data = $_SESSION['nova']['data'] ?? [];
        $summary = $this->buildProfileSummary($data);

        return [
            'text' => "Merci, votre profil est complet ! ✅\n\nVoici un récapitulatif :\n\n" . $summary . "\n\n📝 Vous pouvez compléter ou corriger votre profil sur la page **Mon Profil**.\n📋 Consultez les offres disponibles dans l'onglet **Offres**.\n\nUn recruteur examinera votre candidature après soumission. Bonne chance ! 🍀",
            'options' => ['🔄 Recommencer', '🏠 Retour'],
            'profile' => $data,
        ];
    }

    private function handlePostConfirm(string $msg): array
    {
        $lower = mb_strtolower($msg);

        if ($this->matchesAny($lower, ['recommencer', 'reset', 'nouveau', 'nouvelle', '🔄'])) {
            $this->reset();
            return $this->handleWelcome();
        }

        // Allow free questions after profile completion
        if ($this->matchesAny($lower, ['question', '❓', 'aide', 'help'])) {
            $_SESSION['nova']['state'] = self::STATE_FREEQA;
            return [
                'text' => "Bien sûr ! 😊 Posez-moi votre question.",
                'options' => ['💡 Conseils entretien', '📝 Conseils CV', '🔙 Retour au menu'],
            ];
        }

        // Try Ollama for any other message
        return $this->askOllama($msg);
    }

    /**
     * Handle free-form Q&A — messages are sent to Ollama for intelligent responses.
     */
    private function handleFreeQA(string $msg): array
    {
        $lower = mb_strtolower($msg);

        // Return to main menu
        if ($this->matchesAny($lower, ['retour', 'menu', 'accueil', '🔙', 'retour au menu'])) {
            $_SESSION['nova']['state'] = self::STATE_INTENT;
            return $this->welcomeMessage();
        }

        // Start profile collection from Q&A mode
        if ($this->matchesAny($lower, ['postuler', 'offre', 'candidature', '🎯'])) {
            $_SESSION['nova']['state'] = self::STATE_COLLECTING;
            $_SESSION['nova']['field_index'] = 0;
            $firstField = array_values(self::FIELDS)[0];
            return [
                'text' => "Parfait ! 🚀 Je vais vous aider à construire votre profil.\n\n" . $firstField['q'],
                'options' => $firstField['options'] ?? null,
            ];
        }

        // Send to Ollama AI
        return $this->askOllama($msg);
    }

    /* ─────────────────────────────────── */
    /*           HELPER METHODS           */
    /* ─────────────────────────────────── */

    private function moveToOrientation(): array
    {
        $_SESSION['nova']['state'] = self::STATE_ORIENTATION;

        // Suggest job types based on skills
        $data = $_SESSION['nova']['data'] ?? [];
        $skills = mb_strtolower($data['competences_techniques_raw'] ?? '');
        $suggestions = $this->suggestJobTypes($skills);

        $sugText = '';
        if (!empty($suggestions)) {
            $sugText = "\n\n🎯 D'après vos compétences, je vous recommande de regarder les postes de type : **" . implode(', ', $suggestions) . "**.";
        }

        return $this->handleOrientation('');
    }

    private function suggestJobTypes(string $skills): array
    {
        $types = [];
        $map = [
            'Développeur'           => ['php', 'javascript', 'python', 'java', 'react', 'angular', 'vue', 'node', 'laravel', 'django', 'c++', 'c#', 'ruby', 'go', 'rust', 'swift', 'kotlin', 'flutter', 'html', 'css', 'sql', 'git', 'docker', 'api'],
            'Data Analyst'          => ['data', 'sql', 'power bi', 'tableau', 'excel', 'pandas', 'r ', 'statistique', 'analyse'],
            'IA / Machine Learning' => ['machine learning', 'deep learning', 'tensorflow', 'pytorch', 'nlp', 'ia ', 'intelligence artificielle', 'ai ', 'scikit', 'keras', 'cv ', 'computer vision'],
            'Embarqué / Systèmes'   => ['embarqué', 'embedded', 'fpga', 'microcontrôleur', 'arduino', 'stm32', 'rtos', 'vhdl', 'linux kernel'],
            'Design'                => ['figma', 'sketch', 'adobe', 'photoshop', 'illustrator', 'ui', 'ux', 'design', 'canva'],
            'Marketing'             => ['marketing', 'seo', 'google ads', 'facebook ads', 'community', 'social media', 'content'],
            'Commercial'            => ['vente', 'commercial', 'négociation', 'crm', 'b2b', 'b2c', 'prospection'],
            'RH'                    => ['recrutement', 'rh', 'ressources humaines', 'paie', 'formation', 'talent'],
        ];

        foreach ($map as $type => $keywords) {
            foreach ($keywords as $kw) {
                if (str_contains($skills, $kw)) {
                    $types[] = $type;
                    break;
                }
            }
        }

        return $types ?: ['Développeur'];
    }

    private function validateField(string $key, array $def, string $value): string|false
    {
        $val = trim($value);
        if (empty($val) && ($def['required'] ?? false)) {
            return false;
        }
        if (empty($val)) {
            return $val;
        }

        $validate = $def['validate'] ?? null;

        if ($validate === 'email') {
            $val = filter_var($val, FILTER_VALIDATE_EMAIL);
            return $val !== false ? $val : false;
        }

        if ($validate === 'int') {
            if (!is_numeric($val)) return false;
            return (string)(int)$val;
        }

        if ($validate === 'year') {
            $y = (int)$val;
            if ($y < 1950 || $y > (int)date('Y') + 5) return false;
            return (string)$y;
        }

        // Options validation (case insensitive match)
        if (!empty($def['options'])) {
            $matched = false;
            foreach ($def['options'] as $opt) {
                if (mb_strtolower($opt) === mb_strtolower($val)) {
                    $val = $opt;
                    $matched = true;
                    break;
                }
            }
            // Accept free text too for flexibility
        }

        return $val;
    }

    private function validationError(array $def): string
    {
        $validate = $def['validate'] ?? null;
        if ($validate === 'email') {
            return "❌ Cette adresse e-mail ne semble pas valide. Pouvez-vous la vérifier ?";
        }
        if ($validate === 'int') {
            return "❌ Merci d'entrer un nombre entier.";
        }
        if ($validate === 'year') {
            return "❌ Merci d'entrer une année valide (ex : 2020).";
        }
        if (!empty($def['required'])) {
            return "❌ Ce champ est obligatoire. Merci de le remplir.";
        }
        return "❌ Entrée invalide, merci de réessayer.";
    }

    private function confirmationSnippet(string $key, ?string $value): string
    {
        if ($value === null || $value === '') {
            return "✓ *Champ ignoré.*";
        }

        $labels = [
            'prenom'                     => 'Prénom',
            'nom'                        => 'Nom',
            'email'                      => 'Email',
            'telephone'                  => 'Téléphone',
            'ville'                      => 'Ville',
            'age'                        => 'Âge',
            'education_niveau'           => 'Niveau d\'études',
            'diplome'                    => 'Diplôme',
            'universite'                 => 'Établissement',
            'annee_diplome'              => 'Année du diplôme',
            'poste_actuel'               => 'Poste',
            'entreprise_actuelle'        => 'Entreprise actuelle',
            'experience_annees'          => 'Années d\'expérience',
            'experience_detail_raw'      => 'Expériences',
            'competences_techniques_raw' => 'Compétences techniques',
            'competences_langues_raw'    => 'Langues',
            'langues_niveau_raw'         => 'Niveaux de langues',
            'certifications_raw'         => 'Certifications',
            'projets_raw'                => 'Projets',
            'disponibilite'              => 'Disponibilité',
            'pretention_salaire'         => 'Prétention salariale',
            'type_contrat'               => 'Type de contrat',
        ];

        $label = $labels[$key] ?? $key;
        $short = mb_strlen($value) > 60 ? mb_substr($value, 0, 57) . '...' : $value;
        return "✓ **{$label}** : {$short}";
    }

    private function buildProfileSummary(array $data): string
    {
        $lines = [];
        $labels = [
            'prenom' => '👤 Prénom', 'nom' => '👤 Nom', 'email' => '📧 Email',
            'telephone' => '📱 Téléphone', 'ville' => '📍 Ville', 'age' => '🎂 Âge',
            'education_niveau' => '🎓 Niveau', 'diplome' => '📜 Diplôme',
            'universite' => '🏫 Établissement', 'annee_diplome' => '📅 Année',
            'poste_actuel' => '💼 Poste', 'entreprise_actuelle' => '🏢 Entreprise',
            'experience_annees' => '⏱️ Expérience', 'competences_techniques_raw' => '🛠️ Compétences',
            'competences_langues_raw' => '🌍 Langues', 'disponibilite' => '📆 Disponibilité',
            'type_contrat' => '📋 Contrat', 'pretention_salaire' => '💰 Salaire',
        ];

        foreach ($labels as $key => $label) {
            $val = $data[$key] ?? null;
            if ($val !== null && $val !== '') {
                if ($key === 'experience_annees') $val .= ' ans';
                $lines[] = "{$label} : {$val}";
            }
        }

        return implode("\n", $lines);
    }

    private function matchesAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, mb_strtolower($needle))) {
                return true;
            }
        }
        return false;
    }

    private function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /* ─────────────────────────────────── */
    /*         OLLAMA AI INTEGRATION       */
    /* ─────────────────────────────────── */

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
     * Falls back gracefully if Ollama is unavailable.
     */
    private function askOllama(string $msg): array
    {
        // Gather any collected profile data as context for Ollama
        $context = $_SESSION['nova']['data'] ?? [];

        $result = $this->getOllamaChat()->ask($msg, $context);

        $reply = [
            'text' => $result['text'],
            'options' => $result['options'] ?? ['🎯 Postuler à une offre', '✏️ Mon profil', '❓ Autre question', '🔙 Retour au menu'],
        ];

        // If we were in intent state and Ollama answered, move to freeqa for continuity
        $state = $_SESSION['nova']['state'] ?? self::STATE_INTENT;
        if ($state === self::STATE_INTENT) {
            $_SESSION['nova']['state'] = self::STATE_FREEQA;
        }

        return $reply;
    }
}
