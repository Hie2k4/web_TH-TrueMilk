<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../signin.php");
    exit;
}

$customer_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$rating = $_POST['rating'];
$comment = trim($_POST['comment']);

// Kiểm tra xem khách hàng đã đánh giá sản phẩm này chưa
$sql_check = "SELECT id FROM product_reviews WHERE product_id = ? AND customer_id = ?";
$stmt = mysqli_prepare($conn, $sql_check);
mysqli_stmt_bind_param($stmt, "ii", $product_id, $customer_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    // Đã có đánh giá → cập nhật
    $sql_update = "UPDATE product_reviews SET rating = ?, comment = ?, updated_at = NOW() 
                   WHERE product_id = ? AND customer_id = ?";
    $stmt = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt, "isii", $rating, $comment, $product_id, $customer_id);
    mysqli_stmt_execute($stmt);
} else {
    // Thêm mới
    $sql_insert = "INSERT INTO product_reviews (product_id, customer_id, rating, comment)
                   VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql_insert);
    mysqli_stmt_bind_param($stmt, "iiis", $product_id, $customer_id, $rating, $comment);
    mysqli_stmt_execute($stmt);
}

header("Location: ../product_detail.php?id=$product_id");
exit;
?>
