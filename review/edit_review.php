<?php
session_start();
require_once '../config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../signin.php");
    exit;
}

$review_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM product_reviews WHERE id = ? AND customer_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $review_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$review = mysqli_fetch_assoc($result);

if (!$review) {
    echo "<div style='padding:20px;color:red;'>Không tìm thấy đánh giá hoặc bạn không có quyền sửa.</div>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sửa đánh giá</title>
<style>
body {
  font-family: 'Segoe UI', Arial, sans-serif;
  background-color: #f7f7f7;
  margin: 0;
  padding: 0;
}

.edit-review-container {
  max-width: 600px;
  margin: 50px auto;
  background-color: #fff;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  border: 1px solid #eee;
}

h2 {
  text-align: center;
  color: #0066cc;
  margin-bottom: 20px;
}

label {
  font-weight: 600;
  color: #333;
}

.rating {
  display: flex;
  flex-direction: row-reverse;
  justify-content: flex-start;
  margin: 10px 0 20px 0;
}

.rating input {
  display: none;
}

.rating label {
  font-size: 30px;
  color: #ccc;
  cursor: pointer;
  transition: color 0.2s ease;
}

.rating input:checked ~ label,
.rating label:hover,
.rating label:hover ~ label {
  color: #ffcc00;
}

textarea {
  width: 100%;
  height: 120px;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 10px;
  font-size: 15px;
  resize: vertical;
  outline: none;
}

textarea:focus {
  border-color: #0066cc;
  box-shadow: 0 0 0 3px rgba(0,102,204,0.1);
}

button {
  display: block;
  width: 100%;
  margin-top: 20px;
  padding: 12px;
  background-color: #0066cc;
  color: white;
  font-weight: 600;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

button:hover {
  background-color: #0052a3;
}

.back-link {
  display: block;
  text-align: center;
  margin-top: 15px;
  color: #0066cc;
  text-decoration: none;
  font-size: 14px;
}

.back-link:hover {
  text-decoration: underline;
}
</style>
</head>
<body>

<div class="edit-review-container">
  <h2>Sửa đánh giá</h2>
  <form method="POST" action="update_review.php">
      <input type="hidden" name="id" value="<?php echo $review['id']; ?>">

      <label>Số sao:</label>
      <div class="rating">
          <?php for ($i = 5; $i >= 1; $i--): ?>
              <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php echo ($review['rating'] == $i ? 'checked' : ''); ?>>
              <label for="star<?php echo $i; ?>">★</label>
          <?php endfor; ?>
      </div>

      <label for="comment">Bình luận:</label>
      <textarea name="comment" id="comment" required><?php echo htmlspecialchars($review['comment']); ?></textarea>

      <button type="submit">Cập nhật đánh giá</button>
  </form>

  <a href="../product_detail.php?id=<?php echo $review['product_id']; ?>" class="back-link">← Quay lại trang sản phẩm</a>
</div>

</body>
</html>
