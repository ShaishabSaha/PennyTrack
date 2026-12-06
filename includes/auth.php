<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
function require_login(): void { if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; } }
function logged_in(): bool { return !empty($_SESSION['user_id']); }
function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Invalid request token.'); } }
function flash(string $type, string $message): void { $_SESSION['flash']=[$type,$message]; }
function get_flash(): ?array { $f=$_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
