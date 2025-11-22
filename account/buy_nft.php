<?php
require_once("../required/session.php");
require_once("../required/sql.php");
require_once("func/auth.php");

if (isset($_GET['id'])) {
    $nft_id = $_GET['id'];
    $user_id = $get_user['id'];

    // Get NFT details
    $sql_nft = "SELECT * FROM nfts WHERE id = ?";
    $stmt = mysqli_prepare($con, $sql_nft);
    mysqli_stmt_bind_param($stmt, "i", $nft_id);
    mysqli_stmt_execute($stmt);
    $result_nft = mysqli_stmt_get_result($stmt);
    $nft = mysqli_fetch_assoc($result_nft);
    $nft_price = $nft['current_price'];
    $seller_id = $nft['user_id'];

    // Check if the user is trying to buy their own NFT
    if ($seller_id == $user_id) {
        header("Location: explore.php?error=own_nft");
        exit();
    }

    // Check if the user has enough balance
    if ($get_user['balance'] >= $nft_price) {
        // Start transaction
        mysqli_begin_transaction($con);

        try {
            // Deduct from buyer's balance
            $sql_deduct = "UPDATE users SET balance = balance - ? WHERE id = ?";
            $stmt = mysqli_prepare($con, $sql_deduct);
            mysqli_stmt_bind_param($stmt, "di", $nft_price, $user_id);
            mysqli_stmt_execute($stmt);

            // Add to seller's balance
            $sql_add = "UPDATE users SET balance = balance + ? WHERE id = ?";
            $stmt = mysqli_prepare($con, $sql_add);
            mysqli_stmt_bind_param($stmt, "di", $nft_price, $seller_id);
            mysqli_stmt_execute($stmt);

            // Update NFT ownership
            $sql_update_nft = "UPDATE nfts SET user_id = ?, status = 'Idle' WHERE id = ?";
            $stmt = mysqli_prepare($con, $sql_update_nft);
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $nft_id);
            mysqli_stmt_execute($stmt);

            // Record the transaction for the buyer
            $sql_transaction_buyer = "INSERT INTO transactions (user_id, nft_id, amount, type) VALUES (?, ?, ?, 'purchase')";
            $stmt = mysqli_prepare($con, $sql_transaction_buyer);
            mysqli_stmt_bind_param($stmt, "iid", $user_id, $nft_id, $nft_price);
            mysqli_stmt_execute($stmt);

            // Record the transaction for the seller
            $sql_transaction_seller = "INSERT INTO transactions (user_id, nft_id, amount, type) VALUES (?, ?, ?, 'sale')";
            $stmt = mysqli_prepare($con, $sql_transaction_seller);
            mysqli_stmt_bind_param($stmt, "iid", $seller_id, $nft_id, $nft_price);
            mysqli_stmt_execute($stmt);

            // Commit the transaction
            mysqli_commit($con);

            header("Location: my-nfts.php?purchased=true");
        } catch (mysqli_sql_exception $exception) {
            mysqli_rollback($con);
            header("Location: explore.php?error=transaction_failed");
        }
    } else {
        header("Location: explore.php?error=insufficient_balance");
    }
}
