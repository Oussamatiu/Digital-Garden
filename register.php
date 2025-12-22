<?php
session_start();
include 'config/database.php';

$_SESSION['errors'] = $_SESSION['errors'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $_SESSION['errors'] = [];

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirmPassword'] ?? '';

    if (empty($username)) {
        $_SESSION['errors'][] = "Username is required";
    } elseif (!preg_match("/^[a-zA-Z0-9]{3,20}$/", $username)) {
        $_SESSION['errors'][] = "Username must be 3–20 letters or numbers";
    }

    if (empty($email)) {
        $_SESSION['errors'][] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['errors'][] = "Invalid email format";
    }

    if (strlen($password) < 6) {
        $_SESSION['errors'][] = "Password must be at least 6 characters";
    }

    if ($password !== $confirm) {
        $_SESSION['errors'][] = "Passwords do not match";
    }

    if (empty($_SESSION['errors'])) {
        $check = mysqli_prepare($conn, "SELECT id FROM User WHERE nom = ? OR email = ?");
        mysqli_stmt_bind_param($check, "ss", $username, $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $_SESSION['errors'][] = "Username or email already exists";
        }
        mysqli_stmt_close($check);
    }

    if (empty($_SESSION['errors'])) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn,"INSERT INTO User (nom, email, password) VALUES (?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashedPassword);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['user'] = [
                'username' => $username,
                'email' => $email
            ];
            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['errors'][] = "Database error";
        }
        mysqli_stmt_close($stmt);
    }

    mysqli_close($conn);
    header("Location: register.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
        function validate() {
            const username = document.querySelector('[name="username"]').value.trim();
            const email = document.querySelector('[name="email"]').value.trim();
            const password = document.querySelector('[name="password"]').value;
            const confirm = document.querySelector('[name="confirmPassword"]').value;

            const usernameRegex = /^[a-zA-Z0-9]{3,20}$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!usernameRegex.test(username)) {
                alert("Username must be 3–20 letters or numbers");
                return false;
            }

            if (!emailRegex.test(email)) {
                alert("Invalid email");
                return false;
            }

            if (password.length < 6) {
                alert("Password must be at least 6 characters");
                return false;
            }

            if (password !== confirm) {
                alert("Passwords do not match");
                return false;
            }
            return true;
        }
    </script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">Create Account</h3>

                    <?php if (!empty($_SESSION['errors'])): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($_SESSION['errors'] as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php unset($_SESSION['errors']); ?>
                    <?php endif; ?>

                    <form method="post" onsubmit="return validate()">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirmPassword" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Register
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
