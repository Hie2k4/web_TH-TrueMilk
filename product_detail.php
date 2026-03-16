

<?php 
session_start();
require_once 'config/config.php';

// Lấy ID sản phẩm từ URL
$product_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Lấy ID sản phẩm từ URL
$product_id = isset($_GET['id']) ? $_GET['id'] : 0;

// ...truy vấn sản phẩm...

// Hiển thị alert popup nếu thêm thành công
if (isset($_GET['add_cart']) && $_GET['add_cart'] === 'success') {
    echo "<script>
        window.onload = function() {
            alert('Đã thêm sản phẩm vào giỏ hàng!');
        }
    </script>";
}

// Truy vấn thông tin sản phẩm
$sql = "SELECT p.*, c.name as category_name 
        FROM products p
        INNER JOIN categories c ON p.category_id = c.id
        WHERE p.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header("Location: index.php");
    exit;
}

$page_title = $product['name'];
include 'web/components/head.php';
?>
<body>
    <!-- header -->
    <?php include 'web/components/header.php'; ?>
    <div class="product-detail-breadcrumb">
        <a href="index.php">Trang chủ</a> > 
        <a href="#"><?php echo $product['category_name']; ?></a> > 
        <?php echo $product['name']; ?>
    </div>

    <div class="product-detail-container">
        <div class="product-detail-image">
            <img src="<?php echo str_replace('../', '', $product['image']); ?>" alt="<?php echo $product['name']; ?>" />
        </div>
        <div class="product-detail-info">
            <h1 class="product-detail-title">
                <?php echo $product['name']; ?>
            </h1>

            <div class="product-detail-price-wrapper">
                <span class="product-detail-price"><?php echo number_format($product['price'], 0, ',', '.'); ?>đ</span>
            </div>

            <div class="product-detail-meta">
                <p class="product-detail-meta-item">
                    <span class="product-detail-meta-label">Trạng thái:</span>
                    <span class="product-detail-status <?php echo $product['quantity'] > 0 ? 'product-detail-status-active' : 'product-detail-status-inactive'; ?>">
                        <?php echo $product['quantity'] > 0 ? 'Còn hàng' : 'Hết hàng'; ?>
                    </span>
                </p>
                <p class="product-detail-meta-item">
                    <span class="product-detail-meta-label">Số lượng:</span>
                    <span class="product-detail-quantity"><?php echo $product['quantity']; ?> sản phẩm</span>
                </p>
                <p class="product-detail-meta-item">
                    <span class="product-detail-meta-label">Ngày tạo:</span>
                    <span class="product-detail-date"><?php echo date('d/m/Y', strtotime($product['created_at'])); ?></span>
                </p>
                <p class="product-detail-meta-item">
                    <span class="product-detail-meta-label">Danh mục:</span>
                    <span class="product-detail-category"><?php echo $product['category_name']; ?></span>
                </p>
            </div>

            <div class="product-detail-description">
                <h3 class="product-detail-description-title">Mô tả sản phẩm</h3>
                <p class="product-detail-description-content">
                    <?php echo nl2br($product['description']); ?>
                </p>
            </div>

            <!-- <div class="product-detail-promotions">
                <h3 class="product-detail-promotions-title">Ưu đãi</h3>
                <div class="product-detail-promotion-item">
                    <i class="fas fa-check-circle" style="color: #0066cc"></i>
                    <span>Giảm đến 200.000đ khi thanh toán qua Kredivo</span>
                </div>
                <div class="product-detail-promotion-item">
                    <i class="fas fa-check-circle" style="color: #0066cc"></i>
                    <span>Dây đeo Apple Watch chính hãng Apple giảm 100.000đ</span>
                </div>
                <div class="product-detail-promotion-item">
                    <i class="fas fa-check-circle" style="color: #0066cc"></i>
                    <span>Mua combo phụ kiện Non Apple giảm đến 200.000đ</span>
                </div>
            </div> -->

            <!-- <button class="product-detail-buy-btn">MUA NGAY</button> -->
            <div class="product-detail-actions">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="order.php?id=<?php echo $product_id; ?>" class="product-detail-btn primary">MUA NGAY</a>
                    <form method="post" action="add_to_cart.php" class="product-detail-cart-form">
                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                        <input type="number" name="quantity" min="1" max="<?php echo $product['quantity']; ?>" value="1" class="product-detail-quantity-input">
                        <button type="submit" class="product-detail-btn secondary">Thêm vào giỏ hàng</button>
                    </form>
                <?php else: ?>
                    <a href="signin.php" onclick="alert('Vui lòng đăng nhập để mua hàng!');" class="product-detail-btn primary">MUA NGAY</a>
                    <a href="signin.php" onclick="alert('Vui lòng đăng nhập để thêm vào giỏ hàng!');" class="product-detail-btn secondary">Thêm vào giỏ hàng</a>
                <?php endif; ?>
            </div>

            <?php include 'review/review_section.php'; ?>    
        </div>
    </div>
    <?php include 'web/components/footer.php';?>
</body>
<style>
    /* ===============================
   Nút MUA NGAY & THÊM VÀO GIỎ HÀNG
=============================== */
.product-detail-actions {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-top: 20px;
}

.product-detail-btn {
  flex: 1;
  padding: 14px 0;
  text-align: center;
  border-radius: 10px;
  font-size: 16px;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.2s ease;
  border: none;
}

.product-detail-btn.primary {
  background-color: #0066cc;
  color: white;
}

.product-detail-btn.primary:hover {
  background-color: #0052a3;
}

.product-detail-btn.secondary {
  background-color: #009688;
  color: white;
}

.product-detail-btn.secondary:hover {
  background-color: #00796b;
}

/* Form giỏ hàng */
.product-detail-cart-form {
  display: flex;
  align-items: center;
  gap: 10px;
  flex: 1;
}

.product-detail-quantity-input {
  width: 60px;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  text-align: center;
  font-size: 15px;
}

</style>
</html>


