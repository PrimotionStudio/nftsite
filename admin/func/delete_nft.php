<?php
session_start();
if (!isset($_SESSION["admin_user"])) {
    header("Location: ../index.php");
    exit();
}
require_once('../../required/sql.php');

if (isset($_GET['id'])) {
    $nft_id = $_GET['id'];

    $sql_delete_nft = "DELETE FROM nfts WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql_delete_nft);
    mysqli_stmt_bind_param($stmt, "i", $nft_id);
    mysqli_stmt_execute($stmt);

    header("Location: ../nfts.php");
}
