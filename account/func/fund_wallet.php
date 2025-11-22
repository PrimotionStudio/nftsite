<?php
require_once("../../required/session.php");
require_once("../../required/sql.php");
require_once("auth.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST["amount"];
    $user_id = $get_user["id"];

    // Placeholder for Paystack integration
    // In a real application, you would redirect to Paystack's payment page
    // and then handle the response in a callback URL.

    // Simulate a successful payment
    $sql = "UPDATE users SET balance = balance + ? WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "di", $amount, $user_id);
    mysqli_stmt_execute($stmt);

    $sql = "INSERT INTO transactions (user_id, amount, type) VALUES (?, ?, 'funding')";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "id", $user_id, $amount);
    mysqli_stmt_execute($stmt);

    header("Location: ../wallet.php?funded=true");
}
