<?php
$envPath = dirname(__DIR__) . '/.env';
use App\Core\DB;
require_once dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($envPath)) {
    DB::loadEnv($envPath);
}

$envVarsToSync = [
    'OLLAMA_BASE_URL', 'OLLAMA_CHAT_ENABLED', 'OLLAMA_CHAT_MODEL',
];
foreach ($envVarsToSync as $k) {
    if (getenv($k) !== false && getenv($k) !== '') {
        $_ENV[$k] = getenv($k);
    }
}
var_dump($_ENV['OLLAMA_BASE_URL'] ?? 'not-set');
var_dump(getenv('OLLAMA_BASE_URL'));

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => ($_ENV['OLLAMA_BASE_URL'] ?? 'http://127.0.0.1:11434') . '/api/tags',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 3,
    CURLOPT_CONNECTTIMEOUT => 2,
    CURLOPT_HTTPGET        => true,
]);
$result = curl_exec($ch);
var_dump($result, curl_error($ch));
