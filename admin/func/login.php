<?php
session_start();
require_once("../../required/sql.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION["admin_user"] = $username;
            header("Location: ../dashboard.php");
        } else {
            header("Location: ../index.php?error=1");
        }
    } else {
        header("Location: ../index.php?error=1");
    }
}
