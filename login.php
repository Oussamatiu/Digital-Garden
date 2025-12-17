<?php
include 'config/database.php';

if (isset($_POST['submit'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE nom = '$username' AND password = '$password'";
    $resulta = mysqli_query($conn, $sql);

    if (!$resulta) {
        die("SQL Error: " . mysqli_error($conn));
    }

    $count = mysqli_num_rows($resulta);

    if ($count === 1) {
        header("Location: index.php");
        exit;
    } else {
        echo "Login failed";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/login.css">
    <title>digital garden</title>
</head>
<body>
    <form class="login" method="POST" action="login.php">
        <label for="">Nom d’utilisateur:</label>
        <input type="text" name="username">
        <label for="">Mot de passe:</label>
        <input type="password" name="password">
        <input type="submit" name="submit" value="se connecter">
    </form>
</body>
</html>