<?php
session_start();
include 'config/database.php';


$errors = [];
echo $_POST['nom'];
if(isset($_GET['update'])){
    $id_theme = $_GET['update'];
    $stmt = mysqli_prepare($conn , 'select * from theme where id = ?');
    mysqli_stmt_bind_param($stmt , 'i' ,$id_theme); 
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $themes = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt); 
    $_session['theme'] = $themes;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['submit'] === 'Créer Theme' ) {
    $nom = trim($_POST['nom'] ?? '');
    $color = $_POST['color'] ?? '';

    if (empty($nom)) {
        $errors[] = "Le nom du thème est requis";
    }
    if (empty($color)) {
        $errors[] = "Veuillez choisir une couleur";
    }

    if (empty($errors)) {
        $user_id = $_SESSION['user']['id'];

        $stmt = mysqli_prepare($conn, "INSERT INTO Theme (nom, coulour, nomber_note, id_user) VALUES (?, ?, 0, ?)");
        if (!$stmt) {
            $errors[] = "Erreur lors de la préparation de la requête: " . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($stmt, "ssi", $nom, $color, $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt); 
            header("Location: theme.php");
            exit;
        }
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: create_theme.php");
        exit;
    }
} elseif($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['submit'] === 'update theme')
{
    $nom = trim($_POST['nom'] ?? '');
    $color = $_POST['color'];
    
    if (empty($nom)) {
        $errors[] = "Le nom du thème est requis";
    }
    if (empty($color)) {
        $errors[] = "Veuillez choisir une couleur";
    }
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: create_theme.php");
        exit;
    }
    
    $stmt = mysqli_prepare($conn , "UPDATE Theme set nom = ? , coulour = ? where id = ?");
    mysqli_stmt_bind_param($stmt,"ssi", $nom ,$color, $_POST['id']);
    mysqli_stmt_execute($stmt);
    header("Location: theme.php");
exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un Theme</title>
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
            <form action="includes/auth.php" method="get">
               <input name="logout" value="Déconnexion" class="btn btn-outline-light"></input> 
            </form>
            
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">Créer un Theme</h2>

    <?php if (!empty($_SESSION['errors'])): ?>
        <div class="alert alert-danger">
            <?php 
            foreach ($_SESSION['errors'] as $error) {
                echo htmlspecialchars($error) . "<br>";
            }
            unset($_SESSION['errors']);
            ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="create_theme.php">
       

         
        <div class="mb-3">
            <label for="nom" class="form-label">Nom du Theme</label>
            <input type="hidden" name="id" value="<?= $_session['theme']['id'] ?? ""; ?>">
            <input type="text" class="form-control" id="nom" name="nom" value="<?= $_session['theme']['nom'] ?? ""; ?>" required>
        </div>

        <div class="mb-3">
            <label for="color" class="form-label">Couleur</label>
            <input type="color" class="form-control form-control-color" id="color" name="color" value="<?= $_session['theme']['coulour'] ?? ""; ?>" title="Choisir une couleur" required>
        </div>

        <input type="submit" name="submit" class="btn btn-primary" value="<?php if (empty($themes)): ?>Créer Theme<?php else: ?>update theme<?php endif; ?>">
            
            </input>
        <a href="themes.php" class="btn btn-secondary">Retour à Mes Themes</a>
       
    </form>
</div>

</body>
</html>
