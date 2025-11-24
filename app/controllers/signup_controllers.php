<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../models/users.php";

class SignupController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        $username = $_POST["username"];
        $email    = $_POST["email"];
        $password = $_POST["password"];

        if ($this->userModel->exists($username, $email)) {
            header("Location: ../../signup.php?error=exists");
            exit;
        }

        if ($this->userModel->register($username, $email, $password)) {
            header("Location: ../../login.php?success=1");
            exit;
        } else {
            header("Location: ../../signup.php?error=failed");
            exit;
        }
    }
}

/* ---------------------------
   🔥 THIS PART IS REQUIRED  
----------------------------*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $controller = new SignupController();
    $controller->register();
}
