<?php
require_once __DIR__ . "/../../config/db.php";

class User {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function exists($username, $email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function register($username, $email, $password) {
        $salt = "R@nd0mStr!ng#2024";
        $hash = hash("sha256", $salt . $password);

        $stmt = $this->conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
        $stmt->bind_param("sss", $username, $email, $hash);
        return $stmt->execute();
    }

    public function checkLogin($username, $hashedPassword) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
        $stmt->bind_param("ss", $username, $hashedPassword);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function emailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        return $res->num_rows > 0;
    }

    public function updatePassword($email, $hashedPassword)
    {
        $stmt = $this->conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->bind_param("ss", $hashedPassword, $email);
        return $stmt->execute();
    }


}
