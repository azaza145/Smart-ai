<?php
/**
 * Quick Gmail SMTP test script.
 * 
 * Usage (local PHP):
 *   php scripts/test_email.php your_recipient@example.com
 *
 * Usage (Docker):
 *   docker compose exec php php scripts/test_email.php your_recipient@example.com
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';

// Load .env
if (file_exists(dirname(__DIR__) . '/.env')) {
    \App\Core\DB::loadEnv(dirname(__DIR__) . '/.env');
}

// CLI only
if (php_sapi_name() !== 'cli') {
    die("This script can only be run from the command line.\n");
}

// Get recipient from argument
$recipient = $argv[1] ?? null;
if (!$recipient || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
    echo "Usage: php scripts/test_email.php <recipient_email>\n";
    echo "Example: php scripts/test_email.php myemail@gmail.com\n";
    exit(1);
}

echo "=== SmartRecruit Gmail SMTP Test ===\n\n";
echo "SMTP Host:  " . ($_ENV['SMTP_HOST'] ?? '(not set)') . "\n";
echo "SMTP Port:  " . ($_ENV['SMTP_PORT'] ?? '(not set)') . "\n";
echo "SMTP User:  " . ($_ENV['SMTP_USER'] ?? '(not set)') . "\n";
echo "SMTP Pass:  " . (isset($_ENV['SMTP_PASS']) ? str_repeat('*', strlen($_ENV['SMTP_PASS'])) : '(not set)') . "\n";
echo "From:       " . ($_ENV['MAIL_FROM_ADDRESS'] ?? '(not set)') . "\n";
echo "To:         $recipient\n\n";

// Validate credentials are not placeholders
if (str_contains($_ENV['SMTP_USER'] ?? '', 'YOUR_GMAIL') || ($_ENV['SMTP_USER'] ?? '') === 'your_email@gmail.com') {
    echo "ERROR: You haven't set your Gmail credentials in .env yet!\n";
    echo "Edit the .env file and replace:\n";
    echo "  SMTP_USER=YOUR_GMAIL_ADDRESS@gmail.com  →  your actual Gmail\n";
    echo "  SMTP_PASS=YOUR_16_CHAR_APP_PASSWORD      →  your App Password\n";
    echo "  MAIL_FROM_ADDRESS=YOUR_GMAIL_ADDRESS@gmail.com  →  your actual Gmail\n";
    exit(1);
}

// Force debug output for the test
$_ENV['SMTP_DEBUG'] = '2';

echo "Sending test email...\n\n";

try {
    $emailService = new \App\Services\EmailService();
    
    // Use reflection to access the mailer directly for a simple test
    $reflection = new ReflectionClass($emailService);
    $mailerProp = $reflection->getProperty('mailer');
    $mailerProp->setAccessible(true);
    $mailer = $mailerProp->getValue($emailService);
    
    $mailer->clearAddresses();
    $mailer->addAddress($recipient);
    $mailer->isHTML(true);
    $mailer->Subject = 'SmartRecruit - Test Email ✅';
    
    $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: linear-gradient(135deg, #1a6b4a 0%, #2d9d6f 100%); padding: 30px; border-radius: 12px 12px 0 0;'>
                <h1 style='color: white; margin: 0;'>✅ SmartRecruit</h1>
                <p style='color: rgba(255,255,255,0.9); margin: 8px 0 0;'>Email Test Successful!</p>
            </div>
            <div style='background: #f8faf9; padding: 30px; border: 1px solid #e0e0e0; border-top: none; border-radius: 0 0 12px 12px;'>
                <h2 style='color: #1a6b4a;'>Félicitations ! 🎉</h2>
                <p>Votre configuration Gmail SMTP fonctionne parfaitement.</p>
                <p>Les emails suivants seront désormais envoyés automatiquement :</p>
                <ul>
                    <li><strong>Candidature reçue</strong> — quand un candidat postule</li>
                    <li><strong>Mise à jour de statut</strong> — quand le recruteur change le statut</li>
                    <li><strong>Alertes emploi</strong> — recommandations IA par email</li>
                </ul>
                <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                <p style='color: #888; font-size: 12px;'>Envoyé depuis SmartRecruit · " . date('Y-m-d H:i:s') . "</p>
            </div>
        </div>
    ";
    
    $mailer->Body = $body;
    $mailer->AltBody = "SmartRecruit - Test Email OK! Your Gmail SMTP is working. " . date('Y-m-d H:i:s');
    
    $result = $mailer->send();
    
    echo "\n========================================\n";
    echo "✅ SUCCESS! Email sent to $recipient\n";
    echo "========================================\n";
    echo "Check your inbox (and spam folder).\n";
    
} catch (\Exception $e) {
    echo "\n========================================\n";
    echo "❌ FAILED to send email.\n";
    echo "========================================\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    echo "Common fixes:\n";
    echo "  1. Make sure 2-Step Verification is ON in your Google Account\n";
    echo "  2. Generate an App Password at: https://myaccount.google.com/apppasswords\n";
    echo "  3. Use the 16-character App Password (not your Gmail password)\n";
    echo "  4. Make sure SMTP_USER matches MAIL_FROM_ADDRESS in .env\n";
    exit(1);
}
