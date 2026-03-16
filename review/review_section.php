<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/config.php';

// Đảm bảo có product_id (từ product_detail.php hoặc GET)
if (!isset($product_id)) {
    $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
}

// Lấy danh sách đánh giá của sản phẩm hiện tại
$review_sql = "SELECT r.*, c.name AS customer_name
               FROM product_reviews r
               INNER JOIN customers c ON r.customer_id = c.id
               WHERE r.product_id = ?
               ORDER BY r.created_at DESC";
$review_stmt = mysqli_prepare($conn, $review_sql);
mysqli_stmt_bind_param($review_stmt, "i", $product_id);
mysqli_stmt_execute($review_stmt);
$review_result = mysqli_stmt_get_result($review_stmt);
$user_has_reviewed = false;
if (isset($_SESSION['user_id'])) {
    $check_sql = "SELECT id FROM product_reviews WHERE product_id = ? AND customer_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "ii", $product_id, $_SESSION['user_id']);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    if (mysqli_num_rows($check_result) > 0) {
        $user_has_reviewed = true;
    }
}
?>

<style>
/* ============ REVIEW SECTION STYLES ============ */
.product-reviews {
  margin-top: 50px;
  padding: 30px 40px;
  background-color: #fafafa;
  border-radius: 10px;
  border: 1px solid #eee;
}

.product-reviews h3 {
  font-size: 22px;
  font-weight: 600;
  color: #222;
  margin-bottom: 20px;
  border-left: 4px solid #0066cc;
  padding-left: 10px;
}

.review-item {
  background: #fff;
  border-radius: 10px;
  border: 1px solid #eee;
  padding: 15px 20px;
  margin-bottom: 15px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  transition: 0.3s ease;
}

.review-item:hover {
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.review-item strong {
  font-size: 15px;
  color: #0066cc;
}

.review-stars {
  margin: 6px 0;
}

.review-stars span {
  font-size: 18px;
  color: #ffcc00;
  margin-right: 2px;
}

.review-item p {
  color: #333;
  font-size: 15px;
  line-height: 1.5;
}

.admin-reply {
  background-color: #f0f8ff;
  border-left: 4px solid #0066cc;
  padding: 10px 15px;
  border-radius: 8px;
  font-size: 14px;
  color: #333;
  margin-top: 10px;
}

.admin-reply strong {
  color: #0052a3;
}

.review-item a {
  font-size: 13px;
  color: #0066cc;
  text-decoration: none;
}

.review-item a:hover {
  text-decoration: underline;
}

/* Form thêm đánh giá */
.review-form {
  margin-top: 25px;
  background: #fff;
  border: 1px solid #eee;
  border-radius: 10px;
  padding: 20px 25px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.review-form h4 {
  font-size: 18px;
  color: #333;
  margin-bottom: 15px;
}

.review-form .rating {
  display: flex;
  flex-direction: row-reverse;
  justify-content: flex-start;
  margin-bottom: 10px;
}

.review-form .rating input {
  display: none;
}

.review-form .rating label {
  font-size: 28px;
  color: #ccc;
  cursor: pointer;
  transition: color 0.2s ease;
}

.review-form .rating input:checked ~ label,
.review-form .rating label:hover,
.review-form .rating label:hover ~ label {
  color: #ffcc00;
}

.review-form textarea {
  width: 100%;
  height: 90px;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 10px;
  resize: vertical;
  font-size: 15px;
  outline: none;
}

.review-form textarea:focus {
  border-color: #0066cc;
  box-shadow: 0 0 0 3px rgba(0,102,204,0.1);
}

.review-form button {
  margin-top: 15px;
  padding: 12px 24px;
  background-color: #0066cc;
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 15px;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.review-form button:hover {
  background-color: #0052a3;
}
</style>

<div class="product-reviews">
  <h3>Đánh giá & Bình luận</h3>

  <?php if ($review_result && mysqli_num_rows($review_result) > 0): ?>
    <?php while ($review = mysqli_fetch_assoc($review_result)): ?>
      <div class="review-item">
        <strong><?php echo htmlspecialchars($review['customer_name']); ?></strong>
        <div class="review-stars">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <span><?php echo $i <= $review['rating'] ? '★' : '☆'; ?></span>
          <?php endfor; ?>
        </div>
        <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>

        <?php if (!empty($review['admin_reply'])): ?>
          <div class="admin-reply">
            <strong>Phản hồi từ Admin:</strong>
            <p><?php echo nl2br(htmlspecialchars($review['admin_reply'])); ?></p>
          </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $review['customer_id']): ?>
          <a href="review/edit_review.php?id=<?php echo $review['id']; ?>">✏️ Sửa</a>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>Chưa có đánh giá nào cho sản phẩm này.</p>
  <?php endif; ?>

  <div class="review-form">
    <?php if (isset($_SESSION['user_id'])): ?>
      <?php if ($user_has_reviewed): ?>
        <p style="color: #555;">Bạn đã đánh giá sản phẩm này.  
        <a href="review/edit_review.php?product_id=<?php echo $product_id; ?>" style="color:#0066cc;">✏️ Sửa đánh giá</a></p>
      <?php else: ?>
        <h4>Thêm đánh giá của bạn</h4>
        <form action="review/submit_review.php" method="POST">
          <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

          <div class="rating">
            <?php for ($i = 5; $i >= 1; $i--): ?>
              <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" required>
              <label for="star<?php echo $i; ?>">★</label>
            <?php endfor; ?>
          </div>

          <textarea name="comment" placeholder="Hãy chia sẻ cảm nhận của bạn..." required></textarea>
          <button type="submit">Gửi đánh giá</button>
        </form>
      <?php endif; ?>
    <?php else: ?>
      <p><a href="signin.php">Đăng nhập</a> để viết đánh giá.</p>
    <?php endif; ?>
  </div>
</div>
