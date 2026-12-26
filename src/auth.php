<?php

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

// get the current user information
function current_user(): ?array {
    // return nothing if not logged in
    if (!isset($_SESSION['user_id'])) return null;

    $stmt = db()->prepare('SELECT id, username, nickname, about FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

// create a new csrf token in the current session
function csrf_token(): string {
    return $_SESSION["csrf_token"] ??= bin2hex(random_bytes(32));
}

// return a html input with the csrf token for forms
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// check if the csrf token is valid
function check_csrf(): void {
    $token = $_POST["csrf_token"] ?? $_SERVER["HTTP_X_CSRF_TOKEN"] ?? '';

    if (!is_string($token) || !hash_equals(csrf_token(), $token)){
        http_response_code(403);
        exit('invalid or expired form');
    }
}

// login an user with the provided id
function log_in(int $userId): void {
    session_regenerate_id(true);
    unset($_SESSION["csrf_token"]);
    $_SESSION['user_id'] = $userId;
}

function require_login(): array {
    $user = current_user();
    if (!$user) {
        // unauthenticated!
        header('Location: /auth/login', true, 303);
        exit("Not authenticated");
    }

    return $user;
}
