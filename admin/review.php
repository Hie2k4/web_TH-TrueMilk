<?php
session_start();
require_once '../config/config.php';

// Bỏ kiểm tra đăng nhập tạm thời để test
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// ====== XÓA ĐÁNH GIÁ ======
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // **LỖI BẢO MẬT: SQL Injection ở đây**. Nên dùng prepared statements.
    $sql = "DELETE FROM product_reviews WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        include 'components/alert_success.php';
        echo "<script>showSuccessAlert('Xóa đánh giá thành công!');</script>";
    } else {
        include 'components/alert_danger.php';
        echo "<script>showDangerAlert('Xóa đánh giá thất bại!');</script>";
    }
}

// ====== PHẢN HỒI ADMIN ======
if (isset($_POST['reply_submit'])) {
    $id = $_POST['review_id'];
    $reply = mysqli_real_escape_string($conn, $_POST['admin_reply']);

    // **LỖI BẢO MẬT: SQL Injection ở đây**. Nên dùng prepared statements.
    $sql = "UPDATE product_reviews SET admin_reply = '$reply', updated_at = NOW() WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        include 'components/alert_success.php';
        echo "<script>showSuccessAlert('Phản hồi đánh giá thành công!');</script>";
    } else {
        include 'components/alert_danger.php';
        echo "<script>showDangerAlert('Phản hồi đánh giá thất bại!');</script>";
    }
}

// ====== LẤY DANH SÁCH SẢN PHẨM CÓ ĐÁNH GIÁ ======
// Lấy danh sách sản phẩm (chỉ những sản phẩm có đánh giá hoặc muốn hiển thị tất cả)
// Tôi sẽ lấy tất cả các sản phẩm để làm cấu trúc chính.
$sql_products = "SELECT DISTINCT p.id, p.name 
                 FROM products p
                 INNER JOIN product_reviews r ON p.id = r.product_id
                 ORDER BY p.name ASC"; // Sắp xếp theo tên sản phẩm
$products_result = mysqli_query($conn, $sql_products);

$page_title = "Quản lý bình luận & đánh giá theo sản phẩm";
?>
<?php include 'components/head.php'; ?>
<body>
    <div class="container">
        <?php include 'components/menubar.php'; ?>

        <div class="main-content">
            <?php include 'components/header.php'; ?>

            <div class="content">
                <h2>Quản lý đánh giá theo Sản phẩm</h2>
                <hr>

                <?php if (mysqli_num_rows($products_result) > 0): ?>
                    <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
                        <div class="product-review-group" style="margin-bottom: 40px; border: 1px solid #ddd; padding: 15px; border-radius: 8px;">
                            <h3 style="background-color: #f7f7f7; padding: 10px; border-radius: 4px;">
                                Sản phẩm: <?php echo htmlspecialchars($product['name']); ?> (ID: <?php echo $product['id']; ?>)
                            </h3>
                            
                            <?php
                            // ====== LẤY DANH SÁCH ĐÁNH GIÁ CỦA SẢN PHẨM NÀY ======
                            $product_id = $product['id'];
                            $sql_reviews = "SELECT r.*, c.name AS customer_name
                                            FROM product_reviews r
                                            INNER JOIN customers c ON r.customer_id = c.id
                                            WHERE r.product_id = '$product_id'
                                            ORDER BY r.created_at DESC";
                            $reviews_result = mysqli_query($conn, $sql_reviews);
                            ?>

                            <table class="data-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">ID</th>
                                        <th style="width: 15%;">Khách hàng</th>
                                        <th style="width: 10%;">Đánh giá</th>
                                        <th style="width: 20%;">Bình luận</th>
                                        <th style="width: 30%;">Phản hồi Admin</th>
                                        <th style="width: 10%;">Ngày đăng</th>
                                        <th style="width: 10%;">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($reviews_result) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($reviews_result)): ?>
                                            <tr>
                                                <td><?php echo $row['id']; ?></td>
                                                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                                <td>
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <span style="color:<?php echo $i <= $row['rating'] ? '#ffcc00' : '#ccc'; ?>">★</span>
                                                    <?php endfor; ?>
                                                </td>
                                                <td style="max-width:250px;"><?php echo nl2br(htmlspecialchars($row['comment'])); ?></td>
                                                <td style="max-width:250px;">
                                                    <form method="POST" class="reply-form">
                                                        <input type="hidden" name="review_id" value="<?php echo $row['id']; ?>">
                                                        <textarea name="admin_reply" rows="2" placeholder="Nhập phản hồi..." style="width:100%;border-radius:6px;border:1px solid #ddd;padding:6px;"><?php echo htmlspecialchars($row['admin_reply']); ?></textarea>
                                                        <button type="submit" name="reply_submit" class="btn btn-primary" style="margin-top:5px;">Gửi</button>
                                                    </form>
                                                </td>
                                                <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                                <td>
                                                    <a href="review.php?delete=<?php echo $row['id']; ?>" class="btn btn-delete"
                                                        onclick="return confirm('Bạn có chắc chắn muốn xóa tin tức này?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                                
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7">Không có đánh giá nào cho sản phẩm này.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Hiện không có sản phẩm nào có đánh giá.</p>
                <?php endif; ?>
                
            </div>
        </div>
    </div> 
</body>
</html>