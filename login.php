<?php
session_start();
include 'config/database.php';

$_SESSION['login_error'] = $_SESSION['login_error'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $_SESSION['login_error'] = '';

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "All fields are required";
        header("Location: login.php");
        exit;
    }

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, nom, email, `password` FROM User WHERE email = ?"
    );

    if (!$stmt) {
        die(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    var_dump($user);

    if ($user && password_verify($password, $user['password'])) {
     
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['nom'],
            'email' => $user['email']
        ];

        header("Location: dashboard.php");
        exit;

    } else {
   
        $_SESSION['login_error'] = "Invalid email or password";
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<section class="vh-100 bg-dark">
    <div class="container h-100">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-md-6 col-lg-5">
                <div class="card text-white bg-dark border-light">
                    <div class="card-body p-5 text-center">

                        <form method="POST">

                            <h2 class="fw-bold mb-3 text-uppercase">Login</h2>
                            <p class="text-white-50 mb-4">Enter your email and password</p>

                            <?php if (!empty($_SESSION['login_error'])): ?>
                                <div class="alert alert-danger">
                                    <?= htmlspecialchars($_SESSION['login_error']) ?>
                                </div>
                                <?php unset($_SESSION['login_error']); ?>
                            <?php endif; ?>

                            <div class="mb-4">
                                <input type="email" name="email" class="form-control form-control-lg" required>
                                <label class="form-label">Email</label>
                            </div>

                            <div class="mb-4">
                                <input type="password" name="password" class="form-control form-control-lg" required>
                                <label class="form-label">Password</label>
                            </div>

                            <button class="btn btn-outline-light btn-lg w-100" type="submit">
                                Login
                            </button>

                        </form>

                        <p class="mt-4">
                            Don’t have an account?
                            <a href="register.php" class="text-white-50 fw-bold">Register</a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>
