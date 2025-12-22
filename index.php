<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Garden</title>
    <link rel="stylesheet" href="public/css/index.css">
    <link rel="stylesheet" href="public/css/header.css">
    <link rel="stylesheet" href="public/css/footer.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>
   <?php

   include 'includes/header.php';
   ?>
    <main>
        <div class="container" >
            <h1 class="titer">Digital Garden</h1>
            <p class="P">Bienvenue dans Digital Garden, l’application minimaliste et personnalisable de GreenTech Solutions qui transforme vos idées en un véritable jardin numérique 🌱. Créez votre compte en quelques secondes, puis organisez vos pensées à travers des thèmes visuels comme Productivité, Voyage ou Idées. Chaque thème accueille vos notes, soigneusement structurées pour vous aider à réfléchir, planifier et créer avec clarté. Digital Garden vous offre un espace calme, intuitif et évolutif, où vos idées grandissent à votre rythme, sans distraction, dans une expérience pensée pour la simplicité et la concentration</p>
             <div class="btns">
                <a class="btn-incrire" href="register.php">
                    s'incrire
                </a>
                <a class="btn-connecter" href="login.php">
                    se connecter
                </a>
            </div>
        </div>
    </main>
    <?php
   include 'includes/footer.php';
   ?>
</body>
</html>