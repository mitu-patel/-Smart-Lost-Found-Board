<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=login_required");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['item_id'])) {
    $item_id = intval($_GET['item_id']);

    // Check if user already claimed this item
    $check_stmt = $conn->prepare("SELECT * FROM claims WHERE item_id = ? AND user_id = ?");
    $check_stmt->bind_param("ii", $item_id, $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        // Already claimed
        $_SESSION['claim_msg'] = "You have already claimed this item.";
    } else {
        // Insert claim
        $insert_stmt = $conn->prepare("INSERT INTO claims (item_id, user_id) VALUES (?, ?)");
        $insert_stmt->bind_param("ii", $item_id, $user_id);
        if ($insert_stmt->execute()) {
            $_SESSION['claim_msg'] = "Claim request submitted successfully!";
        } else {
            $_SESSION['claim_msg'] = "Error submitting claim. Try again.";
        }
        $insert_stmt->close();
    }
    $check_stmt->close();
}

header("Location: index.php#app");
exit();
?>
