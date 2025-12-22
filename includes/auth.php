<?php
 include "../config/database.php" ;

session_start();
if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header('location: ../index.php');
}

if (isset($_GET['delete'])) {
    echo $_GET['delete'];
    $theme_id = (int) $_GET['delete'];
    $user_id  = $_SESSION['user']['id'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM Theme WHERE id = ?"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $theme_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: ../theme.php");
    exit;
}


?>
