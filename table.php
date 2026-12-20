<?php
require_once __DIR__ . '/../config.php';
$queries = [
"CREATE TABLE IF NOT EXISTS `user` (`id` INTEGER NOT NULL PRIMARY KEY, `amount` NUMERIC DEFAULT 0, `step` TEXT DEFAULT NULL, `data` TEXT DEFAULT NULL, `link` TEXT DEFAULT NULL, `name` TEXT DEFAULT NULL, `username` TEXT DEFAULT NULL, `silent` TEXT DEFAULT 'false', `copy` TEXT DEFAULT 'false', `create_at` INTEGER DEFAULT NULL, `update_at` INTEGER DEFAULT NULL)",
"CREATE TABLE IF NOT EXISTS `links` (`id` INTEGER NOT NULL, `link` TEXT NOT NULL UNIQUE, `create_at` INTEGER NOT NULL)",
"CREATE INDEX IF NOT EXISTS `idx_link_user` ON `links` (`id`)",
"CREATE TABLE IF NOT EXISTS `messages` (`id` INTEGER PRIMARY KEY AUTOINCREMENT, `from` INTEGER NOT NULL, `to` INTEGER NOT NULL, `message` TEXT NOT NULL, `attachment` TEXT DEFAULT NULL, `attachment_type` TEXT DEFAULT NULL, `status` TEXT DEFAULT 'unseen', `message_id` TEXT DEFAULT NULL, `reply_message` TEXT DEFAULT NULL, `time` TEXT NOT NULL, `date` TEXT NOT NULL)",
"CREATE INDEX IF NOT EXISTS `idx_messages_to` ON `messages` (`to`)",
"CREATE INDEX IF NOT EXISTS `idx_messages_from` ON `messages` (`from`)",
"CREATE TABLE IF NOT EXISTS `buy` (`key` INTEGER PRIMARY KEY AUTOINCREMENT, `id` INTEGER NOT NULL, `amount` INTEGER NOT NULL, `ip` TEXT DEFAULT NULL, `time` TEXT NOT NULL, `date` TEXT NOT NULL)",
"CREATE TABLE IF NOT EXISTS `channels` (`idoruser` TEXT NOT NULL PRIMARY KEY, `link` TEXT NOT NULL)",
"CREATE TABLE IF NOT EXISTS `admin` (`admin` INTEGER NOT NULL PRIMARY KEY)",
"CREATE TABLE IF NOT EXISTS `block` (`id` INTEGER NOT NULL PRIMARY KEY)",
"CREATE TABLE IF NOT EXISTS `block_user` (`from` INTEGER NOT NULL, `to` INTEGER NOT NULL, UNIQUE (`from`,`to`))",
"CREATE TABLE IF NOT EXISTS `settings` (`main_menu` TEXT DEFAULT 'on', `favorite_user` TEXT DEFAULT 'on', `help_support` TEXT DEFAULT 'on', `charge_account` TEXT DEFAULT 'on', `favorite_link` TEXT DEFAULT 'on')",
"CREATE TABLE IF NOT EXISTS `sendall` (`step` TEXT DEFAULT NULL, `admin` INTEGER DEFAULT NULL, `messageid` INTEGER DEFAULT NULL, `text` TEXT DEFAULT NULL, `chat` TEXT DEFAULT NULL, `sended` INTEGER DEFAULT 0)"
];
foreach ($queries as $q) { if (!$connect->query($q)) { http_response_code(500); exit('Schema error: ' . htmlspecialchars($connect->error)); } }
$connect->query("INSERT INTO `settings` (`main_menu`,`favorite_user`,`help_support`,`charge_account`,`favorite_link`) SELECT 'on','on','on','on','on' WHERE NOT EXISTS (SELECT 1 FROM `settings`)");
$connect->query("INSERT INTO `sendall` (`step`,`sended`) SELECT NULL,0 WHERE NOT EXISTS (SELECT 1 FROM `sendall`)");
if ($admin !== '' && ctype_digit((string)$admin)) { $stmt = $connect->prepare("INSERT OR IGNORE INTO `admin` (`admin`) VALUES (?)"); $stmt->bind_param('i', $admin); $stmt->execute(); $stmt->close(); }
