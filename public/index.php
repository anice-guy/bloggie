<?php
require __DIR__ . "/../src/db.php";
require __DIR__ . "/../src/auth.php";
require __DIR__ . "/../src/router.php";

$router = new Router();

// views
$router->get('/', function() {
    header('Location: /home', true, 302);
});

$router->get('/home', function() {
    $stmt = db()->query('SELECT posts.*, users.username AS author, COALESCE(users.nickname, users.username) AS display_name FROM posts JOIN users ON users.id = posts.user_id ORDER BY posts.id DESC');
    $posts = $stmt->fetchAll();
    $user = current_user();
    $stmt = null;

    require __DIR__ . "/../src/views/home.php";
});

$router->get('/auth/signup', function() {
    require __DIR__ . "/../src/views/signup.php";
});

$router->get('/auth/login', function() {
    require __DIR__ . "/../src/views/login.php";
});

$router->get("/profile/{username}", function(string $username) {
    $user = current_user();

    $stmt = db()->prepare('SELECT id, username, nickname, about FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $profile = $stmt->fetch();
    $stmt = null; //just in case idk

    if (!$profile) {
        http_response_code(404);
        exit("User not found");
    }

    $stmt = db()->prepare('SELECT posts.*, users.username AS author,
        COALESCE(users.nickname, users.username) AS display_name
        FROM posts JOIN users ON users.id = posts.user_id
        WHERE posts.user_id = ?
        ORDER BY posts.id DESC'
    );
    $stmt->execute([$profile['id']]);
    $posts = $stmt->fetchAll();

    require __DIR__ . "/../src/views/profile.php";
});

// settings
$router->get('/settings/profile', function() {
    $user = require_login();

    require __DIR__ . "/../src/views/settings/editProfile.php";
});

// api stuff
// posts

$router->post('/posts', function() {
    $content = trim(str_replace("\r\n", "\n", $_POST['content'] ?? ''));
    $user = require_login();

    if ($content === '' || mb_strlen($content) > 280) {
        http_response_code(422);
        exit('Posts must be 1 to 280 characters.');
    }

    $stmt = db()->prepare('INSERT INTO posts (user_id, content, created_at) VALUES (?, ?, ?)');
    $stmt->execute([$user['id'], $content, gmdate('Y-m-d\TH:i:s\Z')]);
    header('Location: /', true, 303);
    exit();
});

$router->post('/posts/{id}/delete', function(string $id) {
    $user = require_login();

    $stmt = db()->prepare('DELETE FROM posts WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $user["id"]]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        exit('Not found');
    }

    header('Location: /', true, 303);
});

// authentication

$router->post('/auth/signup', function() {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-z0-9_.]{3,20}$/iD', $username) || strlen($password) < 8 || strlen($password) > 72) {
        http_response_code(422);
        exit("Invalid username or password");
    }

    try {
        $stmt = db()->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    } catch(PDOException $e) {
        if ($e->getCode() != '23000') throw $e;
        http_response_code(409);
        exit('That username is taken');
    }

    log_in((int) db()->lastInsertId());
    header('Location: /', true, 303);
    exit();
});

$router->post('/auth/login', function() {
    $stmt = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
    $stmt->execute([$_POST['username'] ?? '']);
    $user = $stmt->fetch();

    if (!$user || !password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        http_response_code(401);
        exit('Wrong username or password');
    }

    log_in($user['id']);
    header('Location: /', true, 303);
    exit();
});

$router->post('/auth/logout', function() {
    $_SESSION = [];
    session_destroy();
    header('Location: /', true, 303);
    exit();
});

// settings
$router->post('/settings/profile', function() {
    $nick = trim($_POST['nickname'] ?? '');
    $about = trim(str_replace("\r\n", "\n", $_POST['about-me'] ?? ''));
    $user = require_login();

    if (mb_strlen($nick) > 30 || mb_strlen($about) > 150) {
        http_response_code(422);
        exit("Nickname or bio too long");
    }

    $stmt = db()->prepare('UPDATE users SET nickname = ?, about = ? WHERE id = ?');
    $stmt->execute([$nick === '' ? null : $nick, $about === '' ? null : $about, $user["id"]]);

    header('Location: /profile/' . rawurlencode($user['username']), true, 303);
    exit();
});

if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "HEAD"])) {
    check_csrf();
}

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
