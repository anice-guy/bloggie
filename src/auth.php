<?php

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

// get the current user information
function current_user(): ?array {
    // return nothing if not logged in
    if (!isset($_SESSION['user_id'])) return null;

    // return id and username
    $stmt = db()->prepare('SELECT id, username, nickname, about FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

// login an user with the provided id
function log_in(int $userId): void {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}
