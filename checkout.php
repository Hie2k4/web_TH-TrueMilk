<?php
session_start();
require_once 'config/config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

// Lấy giỏ hàng
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cart)) {
    echo "<h2 style='text-align:center;margin:40px 0;'>Giỏ hàng trống!</h2>";
    exit;
}

// Lấy thông tin khách hàng
$user_sql = "SELECT * FROM customers WHERE id = ?";
$user_stmt = mysqli_prepare($conn, $user_sql);
mysqli_stmt_bind_param($user_stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($user_stmt);
$user_result = mysqli_stmt_get_result($user_stmt);
$user = mysqli_fetch_assoc($user_result);

// Lấy thông tin sản phẩm trong giỏ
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $fullname = isset($_POST['fullname']) ? $_POST['fullname'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';
    $note = isset($_POST['note']) ? $_POST['note'] : '';

    // Kiểm tra điều khoản
    if (!isset($_POST['terms']) || $_POST['terms'] != 'on') {
        echo "<script>alert('Vui lòng đồng ý với điều khoản và điều kiện!');</script>";
    } else {
        // Lưu từng sản phẩm trong giỏ hàng thành đơn hàng
        $total_amount = 0;
        foreach ($cart as $product_id => $quantity) {
            $product = getProductInfo($conn, $product_id);
            if (!$product) continue;
            $subtotal = $product['price'] * $quantity;
            $total_amount += $subtotal;

            $order_sql = "INSERT INTO orders (customer_id, product_id, gender, fullname, phone, address, note, total_amount, quantity, status) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
            $order_stmt = mysqli_prepare($conn, $order_sql);
            mysqli_stmt_bind_param($order_stmt, "iisssssdi", 
                $_SESSION['user_id'], 
                $product_id,
                $gender,
                $fullname,
                $phone,
                $address,
                $note,
                $subtotal,
                $quantity
            );
            mysqli_stmt_execute($order_stmt);
        }
        // Xóa giỏ hàng sau khi đặt hàng
        unset($_SESSION['cart']);
        echo "<script>alert('Đặt hàng thành công!');window.location='index.php';</script>";
        exit;
    }
} else {
    // Gán giá trị mặc định từ $user (nếu có) để hiển thị lên form
    $gender = isset($user['gender']) ? $user['gender'] : '';
    $fullname = isset($user['name']) ? $user['name'] : '';
    $phone = isset($user['phone']) ? $user['phone'] : '';
    $address = isset($user['address']) ? $user['address'] : '';
    $note = '';
}


$page_title = "Thanh toán giỏ hàng";


include 'web/components/head.php';
include 'web/components/header.php';
?>

<div class="order_container">
    <form method="POST" action="" class="order-summary">
        <h2 style="margin-bottom:16px;">Thanh toán giỏ hàng</h2>
        <div style="margin-bottom:16px;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f5f5f5;">
                        <th style="padding:8px;">Tên sản phẩm</th>
                        <th style="padding:8px;">Đơn giá</th>
                        <th style="padding:8px;">Số lượng</th>
                        <th style="padding:8px;">Thành tiền</th>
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
                    <tr>
                        <td style="padding:8px;"><?php echo $product['name']; ?></td>
                        <td style="padding:8px;text-align:right;"><?php echo number_format($product['price'], 0, ',', '.'); ?>₫</td>
                        <td style="padding:8px;text-align:center;"><?php echo $quantity; ?></td>
                        <td style="padding:8px;text-align:right;"><?php echo number_format($subtotal, 0, ',', '.'); ?>₫</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right;padding:8px;font-weight:bold;">Tổng cộng:</td>
                        <td style="text-align:right;padding:8px;font-weight:bold;color:#d00;"><?php echo number_format($total, 0, ',', '.'); ?>₫</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="customer-info">
            <h3 class="section-title">Thông tin khách hàng</h3>
            <div class="form-row">
                <div class="form-group gender-select">
                    <label>
                        <input type="radio" name="gender" value="male" <?php echo ($gender == 'male') ? 'checked' : ''; ?> required> Anh
                    <label>
                        <input type="radio" name="gender" value="female" <?php echo ($gender == 'female') ? 'checked' : ''; ?>> Chị
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label for="fullname">Họ và Tên</label>
                <input type="text" id="fullname" name="fullname" placeholder="Nhập họ và tên" value="<?php echo htmlspecialchars($fullname); ?>" required>
            <div class="form-group">
                <label for="phone">Số điện thoại</label>
                <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại" value="<?php echo htmlspecialchars($phone); ?>" required>
        </div>

        <div class="shipping-info">
            <div class="form-group">
                <label for="address">Địa chỉ cụ thể</label>
                <input type="text" id="address" name="address" placeholder="Nhập địa chỉ cụ thể" value="<?php echo htmlspecialchars($address); ?>" required>
            </div>
            <div class="form-group">
                <label for="note">Nhập ghi chú (nếu có)</label>
                <textarea id="note" name="note" placeholder="Nhập ghi chú"><?php echo htmlspecialchars($note); ?></textarea>
            </div>
        </div>

        <div class="total-section">
            <div class="total-amount">
                Tổng tiền: <span class="total-price"><?php echo number_format($total, 0, ',', '.'); ?>₫</span>
            </div>
            <div class="terms-and-conditions">
                <label class="checkbox-item">
                    <input type="checkbox" id="terms" name="terms">
                    Tôi đã đọc và đồng ý với điều khoản và điều kiện của website
                </label>
            </div>
            <button type="submit" class="checkout-button">Tiến hành đặt hàng</button>
        </div>
    </form>
</div>

<style>
        .order_container {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .order-summary {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            width: 900px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 50px;
        }

        .product-header,
        .order-item-summary {
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .product-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-info {
            display: flex;
            align-items: center;
        }

        .product-image {
            width: 70px;
            margin-right: 15px;
        }

        .product-image img {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
        }

        .product-name {
            font-size: 1em;
            margin-bottom: 5px;
        }

        .product-price {
            font-weight: bold;
            color: #333;
            font-size: 1em;
        }

        .order-item-summary {
            display: flex;
            justify-content: space-between;
            font-size: 0.9em;
        }

        .order-total {
            font-weight: bold;
            color: #ff0000;
        }

        .section-title {
            font-size: 1em;
            margin-top: 15px;
            margin-bottom: 10px;
            color: #333;
        }

        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.85em;
            color: #555;
        }

        .form-group input[type="text"],
        .form-group input[type="tel"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 0.85em;
        }

        .select-wrapper {
            position: relative;
            width: 100%;
        }

        .form-group select {
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>');
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 16px;
            padding-right: 30px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 60px;
        }

        .gender-select label {
            display: inline-block;
            margin-right: 15px;
            font-size: 0.9em;
        }

        .shipping-options label {
            display: inline-block;
            margin-right: 15px;
            font-size: 0.9em;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            font-size: 0.85em;
            color: #555;
        }

        .checkbox-item input[type="checkbox"] {
            margin-right: 5px;
            vertical-align: middle;
        }

        .dropdown {
            position: relative;
        }

        .total-section {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #333;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .total-amount {
            display: flex;
            justify-content: space-between;
            font-size: 1em;
            font-weight: bold;
            color: #333;
            align-items: center;
        }

        .total-price {
            color: #d00;
        }

        .terms-and-conditions {
            font-size: 0.8em;
            color: #555;
        }

        .terms-and-conditions .checkbox-item {
            display: flex;
            align-items: center;
        }

        .terms-and-conditions .checkbox-item input[type="checkbox"] {
            margin-right: 5px;
        }

        .terms-and-conditions .checkbox-item a {
            color: #007bff;
            text-decoration: none;
        }

        .terms-and-conditions .checkbox-item a:hover {
            text-decoration: underline;
        }

        .checkout-button {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 10px 20px;
            font-size: 1em;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }

        .checkout-button:hover {
            background-color: #0056b3;
        }
    </style>
<!-- <?php include 'web/components/footer.php'; ?> -->