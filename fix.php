<?php
$text = file_get_contents('app/Controllers/CandidateController.php');

$pos = strpos($text, '$coverLetter = isset(<?php');
if ($pos !== false) {
    $goodPart = substr($text, 0, $pos);
    
    $goodPart .= '$coverLetter = isset($_POST[\'cover_letter\']) ? trim((string) $_POST[\'cover_letter\']) : null;
        Application::create($jobId, $candidate[\'id\'], $coverLetter ?: null);
        
        if (!empty($candidate[\'email\']) && (!isset($candidate[\'email_consent\']) || (int)$candidate[\'email_consent\'] === 1)) {
            $mailer = new \App\Services\EmailService();
            $fullname = trim(($candidate[\'prenom\'] ?? \'\') . \' \' . ($candidate[\'nom\'] ?? \'\'));
            $mailer->sendApplicationReceived($candidate[\'email\'], $fullname, $job[\'title\'] ?? \'Poste\');
        }
        
        $this->flash(\'Candidature envoyée avec succès.\', \'success\');
        header(\'Location: /candidate/applications\');
        exit;
    }

    public function applications(): void
    {
        $user = Auth::user();
        $candidate = Candidate::findByUserId($user[\'id\']);
        if (!$candidate) {
            $candidate = $this->ensureCandidateRecord();
        }
        $list = $candidate ? Application::findByCandidate($candidate[\'id\']) : [];
        $this->layout(\'candidate/applications\', [
            \'title\' => \'Mes candidatures\',
            \'applications\' => $list,
            \'hero_title\' => \'Mes <em style="color:var(--ca);">candidatures</em>\',
            \'hero_sub\' => \'Suivi\',
            \'hero_desc\' => \'Consultez l\\\'état de vos candidatures par offre.\',
        ]);
    }
';

    $pos2 = strpos($text, '    public function results(): void');
    if ($pos2 !== false) {
        $goodPart .= "\n" . substr($text, $pos2);
    } else {
        $goodPart .= "\n    public function results(): void\n    {\n        // missing?\n" . substr($text, $pos+100);
    }
    
    file_put_contents('app/Controllers/CandidateController.php', $goodPart);
    echo "Fixed via PHP";
} else {
    echo "Pattern not found";
}
