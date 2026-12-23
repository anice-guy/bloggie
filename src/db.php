<?php

function db(): PDO {
    static $pdo = null;

    if ($pdo == null) {
        $pdo = new PDO("sqlite:" . __DIR__ . "/../data/bloggie.db", options: [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $pdo->exec('PRAGMA foreign_keys = ON');

        // users table
        $pdo->exec('CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY,
            username TEXT NOT NULL UNIQUE COLLATE NOCASE,
            nickname TEXT,
            about TEXT,
            password_hash TEXT NOT NULL
        )');

        // posts table
        $pdo->exec('CREATE TABLE IF NOT EXISTS posts (
            id INTEGER PRIMARY KEY,
            user_id INTEGER NOT NULL REFERENCES users(id),
            content TEXT NOT NULL,
            created_at TEXT NOT NULL
        )');
    }
    return $pdo;
}
