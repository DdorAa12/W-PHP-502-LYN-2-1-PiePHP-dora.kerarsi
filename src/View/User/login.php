<?php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Connexion</h1>
    <form method="POST" action="/User/login">
        <div>
            <label for="email">Email:</label>
            <input type="email" id="lemail" name="lemail" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="lpassword" name="lpassword" required>
        </div>
        <button type="submit">Login</button>
    </form>
</body>

</html>