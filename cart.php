
<?php
session_start();
require_once 'config/config.php';
include 'web/components/head.php';
include 'web/components/header.php';

// Lấy giỏ hàng từ session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

function getProductInfo($conn, $product_id) {
    $sql = "SELECT p.*, c.name as category_name FROM products p
            INNER JOIN categories c ON p.category_id = c.id
            WHERE p.id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Xử lý xóa sản phẩm khỏi giỏ hàng
if (isset($_GET['remove']) && isset($cart[$_GET['remove']])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit;
}
?>

<div class="cart-container" style="max-width:800px;margin:40px auto 60px;background:#fff;padding:24px 32px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
    <h2 style="margin-bottom:24px;">Giỏ hàng của bạn</h2>
    <?php if (empty($cart)): ?>
        <p>Giỏ hàng trống.</p>
    <?php else: ?>
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f5f5f5;">
                    <th style="padding:10px;">Ảnh</th>
                    <th style="padding:10px;">Tên sản phẩm</th>
                    <th style="padding:10px;">Đơn giá</th>
                    <th style="padding:10px;">Số lượng</th>
                    <th style="padding:10px;">Thành tiền</th>
                    <th style="padding:10px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($cart as $product_id => $quantity):
                    $product = getProductInfo($conn, $product_id);
                    if (!$product) continue;
                    $subtotal = $product['price'] * $quantity;
                    $total += $subtotal;
                ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="text-align:center;padding:10px;">
                        <img src="<?php echo str_replace('../', '', $product['image']); ?>" alt="" style="width:60px;height:auto;border-radius:4px;">
                    </td>
                    <td style="padding:10px;">
                        <strong><?php echo $product['name']; ?></strong><br>
                        <span style="font-size:0.9em;color:#888;"><?php echo $product['category_name']; ?></span>
                    </td>
                    <td style="text-align:right;padding:10px;"><?php echo number_format($product['price'], 0, ',', '.'); ?>₫</td>
                    <td style="text-align:center;padding:10px;"><?php echo $quantity; ?></td>
                    <td style="text-align:right;padding:10px;"><?php echo number_format($subtotal, 0, ',', '.'); ?>₫</td>
                    <td style="text-align:center;padding:10px;">
                        <a href="cart.php?remove=<?php echo $product_id; ?>" style="color:#d00;" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">Xóa</a>
                        <br>
                        <a href="order.php?id=<?php echo $product_id; ?>" style="color:#007bff;">Mua ngay</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align:right;padding:12px 10px;font-weight:bold;">Tổng cộng:</td>
                    <td style="text-align:right;padding:12px 10px;font-weight:bold;color:#d00;"><?php echo number_format($total, 0, ',', '.'); ?>₫</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        <tr>
            <td colspan="6" style="text-align:right; padding-top: 20px;">
                <?php if (!empty($cart)): ?>
                    <form action="checkout.php" method="post" style="display:inline;">
                        <button type="submit" style="background:#0066cc;color:#fff;padding:10px 28px;border:none;border-radius:6px;font-size:16px;font-weight:bold;cursor:pointer;">
                            Thanh toán tất cả
                        </button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endif; ?>
</div>
<?php include 'web/components/footer.php'; ?>