<?php
require __DIR__ . "/../src/db.php";
require __DIR__ . "/../src/router.php";

$router = new Router();

$router->get('/', function() {
    http_response_code(301);
    header('Location: /home');
});

$router->get('/home', function() {
    $posts = db()->query('SELECT * FROM posts ORDER BY id DESC');
    require __DIR__ . "/../src/views/home.php";
});

$router->get('/signup', function() {
    require __DIR__ . "/../src/views/signup.php";
});

$router->post('/posts', function() {
    $content = trim($_POST['content'] ?? '');

    if ($content === '' || mb_strlen($content) > 280) {
        http_response_code(422);
        exit('Posts must be 1 to 280 characters.');
    }

    $stmt = db()->prepare('INSERT INTO posts (author, content, created_at) VALUES (?, ?, ?)');
    $stmt->execute(['guest', $content, gmdate('Y-m-d\TH:i:s\Z')]);
    header('Location: /', true, 303);
});

$router->get("/{username}/profile", function(string $username) {
    echo htmlspecialchars($username . '\'s profile should go here');
});

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
