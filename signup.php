
<?php

require_once __DIR__ . "/app/controllers/signup_controllers.php";

$controller = new SignupController();

// If form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $controller->register();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>

    <!-- LOCAL BOOTSTRAP CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="background"></div>

<div class="card glass-card p-4">

    <button class="btn-close position-absolute top-0 end-0 m-3"></button>

    <h3 class="text-center text-white mb-3">Registration</h3>

    <form id="signupForm" action="app/controllers/signup_controllers.php" method="POST">


        <!-- Name -->
        <div class="mb-2 position-relative">
            <input type="text" class="form-control input-bg" id="username" name="username" placeholder="Username">
            <span class="input-icon">👤</span>
            <small class="text-danger" id="err-username"></small>
        </div>

        <!-- Email -->
        <div class="mb-2 position-relative">
            <input type="email" class="form-control input-bg" id="email" name="email" placeholder="Email">
            <span class="input-icon">✉️</span>
            <small class="text-danger" id="err-email"></small>
        </div>

        <!-- Password -->
        <div class="mb-2 position-relative">
            <input type="password" class="form-control input-bg" id="password" name="password" placeholder="Password">
            <span class="input-icon">🔒</span>
            <small class="text-danger" id="err-password"></small>
        </div>

        <!-- Terms -->
        <div class="form-check mt-1">
            <input class="form-check-input" type="checkbox" id="terms">
            <label class="form-check-label text-white">
                I agree to the terms & conditions
            </label>
        </div>
        <small class="text-danger" id="err-terms"></small>

        <button type="submit" class="btn btn-primary w-100 mt-3">Register</button>

        <?php if (isset($_GET["error"]) && $_GET["error"] === "exists") { ?>
            <p class="text-danger text-center mt-2">Username or Email already exists!</p>
        <?php } ?>


        <p class="text-center text-white mt-2">
            Already have an account?
            <a href="login.php" class="text-white fw-bold">Login</a>
        </p>

    </form>
</div>

<!-- LOCAL BOOTSTRAP JS -->
<script src="bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="public/js/signup_script.js"></script>

</body>
</html>

