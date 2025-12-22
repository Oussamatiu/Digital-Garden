<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Digital Garden - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Digital Garden</a>
        <div class="d-flex">
            <span class="navbar-text text-white me-3">
                <?= htmlspecialchars($_SESSION['user']['username']); ?>
            </span>
            <form action="includes/auth.php" method="get">
                <input type="submit" name="logout" value="Déconnexion"  class="btn btn-outline-light"></input>
            </form>
            
        </div>
    </div>
</nav>

<div class="container mt-5 text-center">
    <h2 class="mb-4">Dashboard</h2>
    <div class="d-flex justify-content-center gap-3">
        <a href="theme.php" class="btn btn-primary btn-lg">manage Themes</a>
        <a href="create_note.php" class="btn btn-success btn-lg">manage Notes</a>
    </div>
</div>
 
</body>
</html>
