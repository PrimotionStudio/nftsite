<?php
session_start();
if (!isset($_SESSION["admin_user"])) {
    header("Location: ../index.php");
    exit();
}
require_once('../../required/sql.php');

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Delete user's NFTs first
    $sql_delete_nfts = "DELETE FROM nfts WHERE user_id = ?";
    $stmt = mysqli_prepare($con, $sql_delete_nfts);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    // Delete user
    $sql_delete_user = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql_delete_user);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    header("Location: ../users.php");
}
