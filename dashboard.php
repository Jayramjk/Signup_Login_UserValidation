<?php
session_start();

// If user not logged in — redirect to login page
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"]; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>

<div class="background_dashboard"></div>

<div class="card glass-card p-4 text-center">

    <h2 class="text-white">Welcome, <?= htmlspecialchars($username) ?> 👋</h2>
    <p class="text-white mt-2">
        You are successfully logged in!
    </p>

    <a href="logout.php" class="btn btn-danger mt-3">Logout</a>

</div>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
