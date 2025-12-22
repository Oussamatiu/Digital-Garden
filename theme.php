<?php

include 'config/database.php';
session_start();
$user_id = $_SESSION['user']['id'];
$stmt = mysqli_prepare($conn, "SELECT id, nom, coulour, nomber_note FROM Theme WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$themes = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Themes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Digital Garden</a>
        <div class="d-flex">
            <span class="navbar-text text-white me-3">
                <?= htmlspecialchars($_SESSION['user']['username']); ?>
            </span>
            <a href="includes/auth.php?logout=true" class="btn btn-outline-light">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Mes Themes</h2>
        <a href="create_theme.php" class="btn btn-primary">Create Theme</a>
    </div>

    <?php if (empty($themes)): ?>
        <div class="alert alert-info">Vous n'avez aucun theme. Cliquez sur "Create Theme" pour en ajouter.</div>
    <?php else: ?>
    <div class="row">
    <?php foreach ($themes as $theme): ?>
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100">
                <div class="card-header text-white"
                     style="background-color: <?= htmlspecialchars($theme['coulour']); ?>">
                    <?= htmlspecialchars($theme['nom']); ?>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Notes: <?= htmlspecialchars($theme['nomber_note']); ?>
                    </p>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="create_theme.php?update=<?= $theme['id']; ?>"
                       class="btn btn-sm btn-warning">
                        Update
                    </a>
                    <form action="includes/auth.php" method="GET"
                          onsubmit="return confirm('Are you sure you want to delete this theme?');">
                        <input type="hidden" name="delete" value="<?= $theme['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger">
                            Delete
                        </button>
                    </form>
                </div>

            </div>
        </div>
    <?php endforeach; ?>
</div>

    <?php endif; ?>
</div>

</body>
</html>
