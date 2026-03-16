<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../signin.php");
    exit;
}

$id = $_POST['id'];
$rating = $_POST['rating'];
$comment = trim($_POST['comment']);
$user_id = $_SESSION['user_id'];

$sql = "UPDATE product_reviews 
        SET rating = ?, comment = ?, updated_at = NOW() 
        WHERE id = ? AND customer_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "isii", $rating, $comment, $id, $user_id);
mysqli_stmt_execute($stmt);

$sql_get = "SELECT product_id FROM product_reviews WHERE id = ?";
$stmt_get = mysqli_prepare($conn, $sql_get);
mysqli_stmt_bind_param($stmt_get, "i", $id);
mysqli_stmt_execute($stmt_get);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_get));

header("Location: ../product_detail.php?id=" . $product['product_id']);
exit;
?>
