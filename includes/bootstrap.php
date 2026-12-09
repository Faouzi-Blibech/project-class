<?php
session_start();
require __DIR__ . '/storage.php';
seed_data();

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function redirect(string $to): never { header('Location: ' . $to); exit; }

function csrf_token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Invalid request token.');
    }
}

function current_user(): ?array {
    return isset($_SESSION['uid']) ? find_by('users', 'id', $_SESSION['uid']) : null;
}
function require_login(): array {
    $u = current_user();
    if (!$u) redirect('login.php');
    return $u;
}
function require_admin(): array {
    $u = require_login();
    if ($u['role'] !== 'admin') { http_response_code(403); exit('Forbidden'); }
    return $u;
}

function flash(?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }

function page_header(string $title): void {
    $u = current_user();
    $msg = flash();
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . e($title) . ' - UniRide</title>'
        . '<link rel="stylesheet" href="assets/css/style.css"></head><body>'
        . '<header class="top"><a class="brand" href="index.php">UniRide</a><nav>'
        . '<a href="search.php">Recherche</a><a href="rides.php">Trajets partages</a>';
    if ($u) {
        echo '<a href="dashboard.php">Tableau de bord</a>';
        if ($u['role'] === 'admin') echo '<a href="admin.php">Admin</a>';
        echo '<a href="logout.php">Deconnexion (' . e($u['name']) . ')</a>';
    } else {
        echo '<a href="login.php">Connexion</a><a href="register.php">Inscription</a>';
    }
    echo '</nav></header><main>';
    if ($msg) echo '<p class="flash">' . e($msg) . '</p>';
}

function page_footer(): void {
    echo '</main><footer>UniRide - A chacun sa destination, a tous une solution.</footer>'
        . '<script src="assets/js/app.js"></script></body></html>';
}
