<?php
require_once __DIR__ . "/app/controllers/login_controllers.php";

$controller = new LoginController();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $controller->login();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>

<div class="background_login"></div>

<div class="card glass-card p-4">

    <h3 class="text-center text-white mb-3">Login</h3>

    <form id="loginForm" action="login.php" method="POST">

        <div class="mb-2 position-relative">
            <input type="text" class="form-control input-bg" id="username" name="username" placeholder="Username">
            <span class="input-icon">👤</span>
            <small class="text-danger" id="err-username"></small>
        </div>

        <div class="mb-2 position-relative">
            <input type="password" class="form-control input-bg" id="password" name="password" placeholder="Password">
            <span class="input-icon">🔒</span>
            <small class="text-danger" id="err-password"></small>
        </div>


        <?php if (isset($_GET["error"])) { ?>
            <p class="text-danger text-center">
                <?= $_GET["error"] === "invalid" ? "Invalid Username or Password!" : "" ?>
            </p>
        <?php } ?>

        <button type="submit" class="btn btn-primary w-100 mt-3">Login</button>

        <p class="text-center text-white mt-2">
            <a href="forgot.php" class="text-white">Forgot Password?</a>
        </p>


        <p class="text-center text-white mt-2">
            Don't have an account?
            <a href="signup.php" class="text-white fw-bold">Register</a>
        </p>

    </form>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="public/js/login_script.js"></script>

</body>
</html>
