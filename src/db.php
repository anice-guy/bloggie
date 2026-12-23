<?php

function db(): PDO {
    static $pdo = null;

    if ($pdo == null) {
        $pdo = new PDO("sqlite:" . __DIR__ . "/../data/bloggie.db", options: [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $pdo->exec('CREATE TABLE IF NOT EXISTS posts (id INTEGER PRIMARY KEY, author TEXT NOT NULL, content TEXT NOT NULL, created_at TEXT NOT NULL)');
    }
    return $pdo;
}
