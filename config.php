<?php
// SQLite storage: no MySQL account or external database required.
error_reporting(0);
function envv($key, $default = '') { $v = getenv($key); return ($v === false || $v === '') ? $default : $v; }
define('API_KEY', envv('BOT_TOKEN', ''));
define('API_URL', 'https://api.telegram.org/bot' . API_KEY . '/');
$admin = envv('ADMIN_ID', '');
$channel = ltrim(envv('FORCE_CHANNEL', ''), '@');
$usernamebot = ltrim(envv('BOT_USERNAME', ''), '@');
$web = rtrim(envv('BOT_WEBHOOK_URL', ''), '/');
$botname = envv('BOT_NAME', 'چت ناشناس');
$channellog = envv('LOG_CHANNEL_ID', '');
$support = ltrim(envv('SUPPORT_USERNAME', ''), '@');
$MerchantID = envv('ZARINPAL_MERCHANT_ID', '');
$hadaddfuns = envv('MIN_CHARGE', '1000');
$maxaddfuns = envv('MAX_CHARGE', '10000');
$token_amount = envv('TOKEN_AMOUNT', '100000');
$start_token = envv('START_TOKEN', '7');
$storage = envv('SQLITE_PATH', __DIR__ . '/storage/chat.sqlite');
$dir = dirname($storage);
if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) { http_response_code(500); exit('Cannot create SQLite storage directory.'); }
require_once __DIR__ . '/sqlite_compat.php';
$connect = new SQLiteCompatConnection($storage);
if ($connect->connect_errno) { http_response_code(500); exit('SQLite database could not be opened. Check storage permissions and SQLite3 extension.'); }
date_default_timezone_set('Asia/Tehran');
