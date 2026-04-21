<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class EmailService
{
    /**
     * @var PHPMailer
     */
    public $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);

        // Server settings
        $this->mailer->isSMTP();
        $this->mailer->Host       = $_ENV['SMTP_HOST'] ?? 'smtp.gmail.com';
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = $_ENV['SMTP_USER'] ?? '';
        $this->mailer->Password   = $_ENV['SMTP_PASS'] ?? '';
        $this->mailer->SMTPSecure = $_ENV['SMTP_SECURE'] ?? PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port       = $_ENV['SMTP_PORT'] ?? 587;
        $this->mailer->CharSet    = 'UTF-8';

        if (isset($_ENV['SMTP_DEBUG'])) {
            $this->mailer->SMTPDebug = (int)$_ENV['SMTP_DEBUG'];
        }

        // Bugfix: some systems have SSL issues with local certificates
        $this->mailer->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        // Recipients
        $fromEmail = $_ENV['MAIL_FROM_ADDRESS'] ?? ($_ENV['SMTP_USER'] ?? '');
        $fromName  = $_ENV['MAIL_FROM_NAME'] ?? 'Recrute IA';
        $this->mailer->setFrom($fromEmail, $fromName);
    }

    /**
     * Notify candidate of a status update.
     */
    public function sendStatusUpdate(string $email, string $name, string $jobTitle, string $status): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);
            $this->mailer->isHTML(true);

            $statusLabels = [
                'submitted'   => 'Envoyée',
                'viewed'      => 'Consultée',
                'shortlisted' => 'Retenue (Shortlist)',
                'hired'       => 'Acceptée / Embauchée',
                'rejected'    => 'Non retenue'
            ];

            $statusLabel = $statusLabels[$status] ?? $status;
            $statusColors = [
                'shortlisted' => '#7c3aed',
                'hired'       => '#10b981',
                'rejected'    => '#ef4444',
                'viewed'      => '#3b82f6'
            ];
            $color = $statusColors[$status] ?? '#6b7280';

            $this->mailer->Subject = "Mise à jour de votre candidature : $jobTitle";

            $body = "
                <div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;'>
                    <div style='background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); padding: 32px; color: white; text-align: center;'>
                        <h1 style='margin: 0; font-size: 24px;'>Recrute <span style='color: #a78bfa;'>IA</span></h1>
                    </div>
                    <div style='padding: 32px;'>
                        <h2 style='color: #111827; margin-top: 0;'>Bonjour $name,</h2>
                        <p style='color: #4b5563; line-height: 1.6;'>
                            Il y a du nouveau pour votre candidature au poste de <strong>$jobTitle</strong>.
                        </p>
                        <div style='margin: 32px 0; padding: 24px; background-color: #f9fafb; border-radius: 8px; text-align: center;'>
                            <p style='margin: 0; color: #6b7280; font-size: 14px; text-transform: uppercase; letter-spacing: 0.05em;'>Nouveau Statut</p>
                            <p style='margin: 8px 0 0; font-size: 20px; font-weight: bold; color: $color;'>$statusLabel</p>
                        </div>
                        <p style='color: #4b5563; line-height: 1.6;'>
                            Vous pouvez consulter les détails de votre candidature en vous connectant à votre espace candidat.
                        </p>
                        <div style='text-align: center; margin-top: 32px;'>
                            <a href='{$_ENV['APP_URL']}/candidate/applications' style='background-color: #4f46e5; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;'>Voir ma candidature</a>
                        </div>
                    </div>
                    <div style='background-color: #f3f4f6; padding: 24px; text-align: center; color: #9ca3af; font-size: 12px;'>
                        Ceci est un message automatique, merci de ne pas y répondre directement.<br>
                        &copy; " . date('Y') . " Recrute IA. Tous droits réservés.
                    </div>
                </div>
            ";

            $this->mailer->Body = $body;
            $this->mailer->AltBody = "Bonjour $name,\n\nVotre candidature pour le poste '$jobTitle' a été mise à jour vers le statut : $statusLabel.\n\nConsultez votre espace candidat : {$_ENV['APP_URL']}/candidate/applications";

            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Failed to send status update email to $email: " . $this->mailer->ErrorInfo);
            return false;
        }
    }

    /**
     * Send job recommendations to a candidate.
     */
    public function sendJobRecommendations(string $email, string $name, array $jobs): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);
            $this->mailer->isHTML(true);

            $this->mailer->Subject = "Nouvelles opportunités correspondant à votre profil !";

            $jobItemsHtml = "";
            foreach ($jobs as $job) {
                $score = round($job['score'] * 100);
                $jobItemsHtml .= "
                    <div style='padding: 16px; border-bottom: 1px solid #f3f4f6;'>
                        <h3 style='margin: 0; color: #111827;'>{$job['title']}</h3>
                        <p style='margin: 4px 0 0; font-size: 14px; color: #6b7280;'>Score de match : <span style='color: #10b981; font-weight: bold;'>$score%</span></p>
                        <div style='margin-top: 12px;'>
                            <a href='{$_ENV['APP_URL']}' style='color: #4f46e5; font-size: 14px; text-decoration: none; font-weight: 500;'>Voir l'offre &rarr;</a>
                        </div>
                    </div>
                ";
            }

            $body = "
                <div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;'>
                    <div style='background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); padding: 32px; color: white; text-align: center;'>
                        <h1 style='margin: 0; font-size: 24px;'>Recrute <span style='color: #34d399;'>IA</span></h1>
                        <p style='margin: 8px 0 0; opacity: 0.9;'>Alertes Emploi Intelligentes</p>
                    </div>
                    <div style='padding: 32px;'>
                        <h2 style='color: #111827; margin-top: 0;'>Bonjour $name,</h2>
                        <p style='color: #4b5563; line-height: 1.6;'>
                            Notre IA a analysé les nouveaux postes publiés et a trouvé des opportunités qui correspondent parfaitement à vos compétences.
                        </p>
                        
                        <div style='margin: 24px 0; border: 1px solid #f3f4f6; border-radius: 8px; overflow: hidden;'>
                            $jobItemsHtml
                        </div>

                        <div style='text-align: center; margin-top: 32px;'>
                            <a href='{$_ENV['APP_URL']}' style='background-color: #059669; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;'>Consulter toutes les offres</a>
                        </div>
                    </div>
                    <div style='background-color: #f3f4f6; padding: 24px; text-align: center; color: #9ca3af; font-size: 12px;'>
                        Vous recevez cet email car vous avez accepté de recevoir des alertes emploi de Recrute IA.<br>
                        &copy; " . date('Y') . " Recrute IA. Tous droits réservés.
                    </div>
                </div>
            ";

            $this->mailer->Body = $body;
            $this->mailer->AltBody = "Bonjour $name,\n\nDécouvrez de nouvelles opportunités correspondant à votre profil sur Recrute IA.\n\nConsultez les offres : {$_ENV['APP_URL']}";

            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Failed to send job alerts email to $email: " . $this->mailer->ErrorInfo);
            return false;
        }
    }

    /**
     * Send a welcome email to a new user.
     */
    public function sendWelcomeEmail(string $email, string $name, string $role): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);
            $this->mailer->isHTML(true);

            $this->mailer->Subject = "Bienvenue sur Recrute IA !";

            $isCandidate = ($role === 'candidate');
            $roleColor = $isCandidate ? '#4f46e5' : '#0ea5e9'; // Indigo or Light Blue
            $roleLabel = $isCandidate ? 'Candidat' : 'Recruteur';
            $nextStep = $isCandidate 
                ? "La prochaine étape consiste à <strong>compléter votre profil et importer votre CV</strong> afin que notre IA puisse vous proposer les meilleures opportunités."
                : "La prochaine étape consiste à <strong>publier votre première offre d'emploi</strong> pour commencer à recevoir des recommandations de profils qualifiés.";
            $actionLink = $isCandidate ? "{$_ENV['APP_URL']}/candidate/profile" : "{$_ENV['APP_URL']}/recruiter/jobs/create";
            $actionText = $isCandidate ? "Compléter mon profil" : "Publier une offre";

            $body = "
                <div style='font-family: sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;'>
                    <div style='background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); padding: 32px; color: white; text-align: center;'>
                        <h1 style='margin: 0; font-size: 24px;'>Recrute <span style='color: #a78bfa;'>IA</span></h1>
                    </div>
                    <div style='padding: 32px;'>
                        <h2 style='color: #111827; margin-top: 0;'>Bonjour $name,</h2>
                        <p style='color: #4b5563; line-height: 1.6;'>
                            Félicitations et bienvenue sur <strong>Recrute IA</strong> ! Votre compte <strong>$roleLabel</strong> a été créé avec succès.
                        </p>
                        <p style='color: #4b5563; line-height: 1.6;'>
                            $nextStep
                        </p>
                        <div style='text-align: center; margin-top: 32px; margin-bottom: 32px;'>
                            <a href='$actionLink' style='background-color: $roleColor; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;'>$actionText</a>
                        </div>
                        <p style='color: #6b7280; font-size: 14px; line-height: 1.5; margin-bottom: 0;'>
                            Si vous avez des questions, n'hésitez pas à nous contacter.<br>
                            L'équipe Recrute IA.
                        </p>
                    </div>
                    <div style='background-color: #f3f4f6; padding: 24px; text-align: center; color: #9ca3af; font-size: 12px;'>
                        Ceci est un message automatique envoyé lors de la création de votre compte.<br>
                        &copy; " . date('Y') . " Recrute IA. Tous droits réservés.
                    </div>
                </div>
            ";

            $this->mailer->Body = $body;
            $this->mailer->AltBody = "Bonjour $name,\n\nBienvenue sur Recrute IA ! Votre compte $roleLabel a été créé avec succès.\n\n$nextStep\n\nConnectez-vous sur : {$_ENV['APP_URL']}";

            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Failed to send welcome email to $email: " . $this->mailer->ErrorInfo);
            return false;
        }
    }
}
