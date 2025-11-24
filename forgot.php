<?php
require_once __DIR__ . "/app/controllers/forgot_controllers.php";

$controller = new ForgotPasswordController();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $controller->resetPassword();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="background_forgot"></div>

<div class="card glass-card p-4">

    <h3 class="text-center text-white mb-3">Reset Password</h3>

    <form id="forgotForm" method="POST" action="forgot.php">

        <div class="mb-2 position-relative">
            <input type="email" class="form-control input-bg" id="email" name="email" placeholder="Enter Your Email">
            <span class="input-icon">✉️</span>
            <small class="text-danger" id="err-email"></small>
        </div>

        <div class="mb-2 position-relative">
            <input type="password" class="form-control input-bg" id="newPassword" name="newPassword" placeholder="New Password">
            <span class="input-icon">🔒</span>
            <small class="text-danger" id="err-password"></small>
        </div>

        <?php if (isset($_GET["success"])) { ?>
            <p class="text-success text-center">Password Updated Successfully!</p>
        <?php } ?>

        <?php if (isset($_GET["error"])) { ?>
            <p class="text-danger text-center">Email not found!</p>
        <?php } ?>

        <button type="submit" class="btn btn-primary w-100 mt-3">Reset Password</button>

        <p class="text-center text-white mt-2">
            Back to Login?
            <a href="login.php" class="text-white fw-bold">Login</a>
        </p>

    </form>
</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="public/js/forgot_script.js"></script>

</body>
</html>
