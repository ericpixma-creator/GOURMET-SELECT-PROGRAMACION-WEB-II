<?php
declare(strict_types=1);
require_once __DIR__.'/config.php';
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ini_set('session.cookie_secure','1');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function e(mixed $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function money(mixed $n): string { return '$'.number_format((float)$n, 0, ',', '.'); }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function requireCsrf(): void { if (!hash_equals(csrf(), (string)($_POST['csrf']??''))) { http_response_code(403); exit('Solicitud inválida (CSRF).'); } }
function currentUser(): ?array { return $_SESSION['user']??null; }
function requireLogin(): void { if (!currentUser()) { header('Location: index.php#ingresar'); exit; } }
function flash(string $msg, string $type='success'): void { $_SESSION['flash']=['msg'=>$msg,'type'=>$type]; }
function go(string $anchor=''): never { header('Location: index.php'.$anchor); exit; }
function qty(mixed $v): ?int { $i=filter_var($v,FILTER_VALIDATE_INT); return $i!==false && $i>=1 && $i<=1000 ? $i : null; }
