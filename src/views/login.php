<?php

?>

<!DOCTYPE html>
<html lang="en">
    <head>
    	<meta charset="UTF-8">
    	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="/app.css">
    	<title>login - bloggie</title>
    </head>

    <body>
        <nav>
            <a href="/home"><h1>bloggie</h1></a>
        </nav>

        <main>
            <form class="auth-form" method="post" action="/auth/login">
                <h2>welcome back</h2>
                <input type="text" name="username" id="username" autocomplete="username" minlength="3" maxlength="20" spellcheck="false" placeholder="Username" required></input>
                <input type="password" name="password" id="password" autocomplete="current-password" minlength="8" maxlength="72" spellcheck="false" placeholder="Password" required></input>
                <button>login</button>
            </form>
        </main>
    </body>
</html>
