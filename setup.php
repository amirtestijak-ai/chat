<?php
// One-time setup endpoint. Set INSTALL_KEY in FadeHost and visit /setup.php?key=...
require_once __DIR__ . '/config.php';
$key = getenv('INSTALL_KEY') ?: '';
if ($key === '' || !isset($_GET['key']) || !hash_equals($key, (string)$_GET['key'])) {
    http_response_code(403); exit('Forbidden');
}
if (API_KEY === '' || $web === '') { http_response_code(500); exit('Set BOT_TOKEN and BOT_WEBHOOK_URL first.'); }
require_once __DIR__ . '/lib/table.php';
$payload = ['url' => $web . '/bot.php'];
$secret = getenv('WEBHOOK_SECRET') ?: '';
if ($secret !== '') $payload['secret_token'] = $secret;
$ch = curl_init(API_URL . 'setWebhook');
curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $payload, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20]);
$result = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);
if ($result === false) { http_response_code(500); exit('Webhook error: ' . htmlspecialchars($err)); }
header('Content-Type: application/json; charset=utf-8');
echo $result;
