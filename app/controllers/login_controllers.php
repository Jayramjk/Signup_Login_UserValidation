<?php
session_start();

require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../models/users.php";

class LoginController {

    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login() {

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $username = $_POST["username"];
            $password = $_POST["password"];

            // same salt used during signup
            $salt = "R@nd0mStr!ng#2024";
            $hashed = hash("sha256", $salt . $password);

            // check user
            $user = $this->userModel->checkLogin($username, $hashed);

            if ($user) {
                $_SESSION["username"] = $username;
                header("Location: /signup_login/dashboard.php");
                exit;
            } else {
                header("Location: /signup_login/login.php?error=invalid");
                exit;
            }

        }
    }
}
