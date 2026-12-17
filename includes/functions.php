<?php
// Starts the session and holds the small functions that all pages share.

require __DIR__ . '/../config.php';

const LOAN_DAYS = 14;

// SameSite=Lax: another website cannot send our forms in the user's name.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Makes text safe to print inside HTML (stops XSS).
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function redirect(string $page): void
{
    header("Location: $page");
    exit;
}

// Saves a message that the next page shows once. Type: success or error.
function flash(string $type, string $text): void
{
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function is_admin(): bool
{
    return ($_SESSION['role'] ?? '') === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Log in first.');
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        flash('error', 'Only an admin can open that page.');
        redirect('index.php');
    }
}

// Pages that change data accept forms (POST) only, never plain links.
function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('index.php');
    }
}

function log_in(array $user): void
{
    session_regenerate_id(true); // a new session id after login
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name']    = $user['name'];
    $_SESSION['role']    = $user['role'];
}

function show_date(string $date): string
{
    return date('j M Y', strtotime($date));
}
