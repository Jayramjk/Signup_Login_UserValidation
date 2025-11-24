<?php
require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../models/users.php";

class ForgotPasswordController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function resetPassword()
    {
        $email = $_POST["email"];
        $newPassword = $_POST["newPassword"];

        // Salt & Hash same method used in signup/login
        $salt = "R@nd0mStr!ng#2024";
        $hashed = hash("sha256", $salt . $newPassword);

        // Check if user exists
        if ($this->userModel->emailExists($email)) {

            // Update password
            $this->userModel->updatePassword($email, $hashed);

            header("Location: /signup_login/forgot.php?success=1");
            exit;

        } else {
            header("Location: /signup_login/forgot.php?error=1");
            exit;
        }
    }
}
