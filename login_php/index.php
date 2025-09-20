<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Inscription</h2>
    <form action="register.php" method="POST">
        <input type="text" name="login" placeholder="Login" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="email" name="mail" placeholder="Email" required>
        <button type="submit">S'inscrire</button>
    </form>

    <h2>Connexion</h2>
    <form action="login.php" method="POST">
        <input type="text" name="login" placeholder="Login" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
