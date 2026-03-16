<?php
session_start();
require_once 'config/config.php';
include 'admin/components/alert_success.php';
include 'admin/components/alert_danger.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$is_editing = false;
$edit_order = null;
$product_id = 0;

// ----------------- KIỂM TRA CHẾ ĐỘ CHỈNH SỬA -----------------
if (isset($_GET['edit_order_id']) && is_numeric($_GET['edit_order_id'])) {
    $edit_order_id = intval($_GET['edit_order_id']);
    
    // Lấy thông tin đơn hàng cần sửa
    $sql_edit = "SELECT * FROM orders WHERE id = ? AND customer_id = ? AND status = 'pending'";
    $stmt_edit = mysqli_prepare($conn, $sql_edit);
    mysqli_stmt_bind_param($stmt_edit, "ii", $edit_order_id, $user_id);
    mysqli_stmt_execute($stmt_edit);
    $result_edit = mysqli_stmt_get_result($stmt_edit);
    $edit_order = mysqli_fetch_assoc($result_edit);

    if ($edit_order) {
        $is_editing = true;
        $product_id = $edit_order['product_id'];
    }
}

// Lấy ID sản phẩm (Dựa trên GET['id'] cho đặt hàng mới, hoặc từ $edit_order cho chỉnh sửa)
if (!$is_editing) {
    $product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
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
    // Nếu sản phẩm không tồn tại, hoặc đang chỉnh sửa đơn hàng đã bị xóa sản phẩm
    header("Location: index.php"); 
    exit();
}

// Lấy thông tin khách hàng (Dùng cho form)
$user_sql = "SELECT * FROM customers WHERE id = ?";
$user_stmt = mysqli_prepare($conn, $user_sql);
mysqli_stmt_bind_param($user_stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($user_stmt);
$user_result = mysqli_stmt_get_result($user_stmt);
$user = mysqli_fetch_assoc($user_result);

// ----------------- Xử lý ĐẶT HÀNG / CẬP NHẬT -----------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $gender = $_POST['gender'];
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $note = $_POST['note'];
    $quantity = isset($_POST['quantity']) ? max(1, intval($_POST['quantity'])) : 1;
    $total_amount = $product['price'] * $quantity;

    if (!$is_editing && (!isset($_POST['terms']) || $_POST['terms'] != 'on')) {
        echo "<script>showDangerAlert('Vui lòng đồng ý với điều khoản và điều kiện!');</script>";
    } else {
        if ($is_editing) {
            // LOGIC CẬP NHẬT ĐƠN HÀNG HIỆN CÓ
            $update_sql = "UPDATE orders SET gender = ?, fullname = ?, phone = ?, address = ?, note = ?, quantity = ?, total_amount = ? 
                           WHERE id = ? AND customer_id = ?";
            $update_stmt = mysqli_prepare($conn, $update_sql);

            mysqli_stmt_bind_param($update_stmt, "sssssisdi", 
                $gender, $fullname, $phone, $address, $note, $quantity, $total_amount, $edit_order_id, $user_id
            );

            if (mysqli_stmt_execute($update_stmt)) {
                echo "<script>
                    showSuccessAlert('Cập nhật đơn hàng thành công!');
                    setTimeout(function() { window.location.href = 'cart.php'; }, 1500); // Quay về trang đơn hàng
                </script>";
            } else {
                echo "<script>showDangerAlert('Có lỗi xảy ra khi cập nhật, vui lòng thử lại!');</script>";
            }

        } else {
            // LOGIC TẠO ĐƠN HÀNG MỚI (Giữ nguyên)
            $order_sql = "INSERT INTO orders (customer_id, product_id, gender, fullname, phone, address, note, quantity, total_amount, status) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
            $order_stmt = mysqli_prepare($conn, $order_sql);

            mysqli_stmt_bind_param($order_stmt, "iisssssid", 
                $_SESSION['user_id'], $product_id, $gender, $fullname, $phone, $address, $note, $quantity, $total_amount
            );

            if (mysqli_stmt_execute($order_stmt)) {
                echo "<script>
                    showSuccessAlert('Đặt hàng thành công!');
                    setTimeout(function() { window.location.href = 'cart.php'; }, 1500); // Chuyển về trang đơn hàng
                </script>";
            } else {
                echo "<script>showDangerAlert('Có lỗi xảy ra khi đặt hàng, vui lòng thử lại!');</script>";
            }
        }
    }
}

// ----------------- GÁN DỮ LIỆU VÀO FORM (cho chế độ chỉnh sửa) -----------------
$form_data = $is_editing ? $edit_order : $user;

// Giá trị ban đầu cho các trường trong form
$initial_quantity = $is_editing ? ($edit_order['quantity'] ?? 1) : 1;
$initial_note = $is_editing ? ($edit_order['note'] ?? '') : '';

$page_title = $is_editing ? "Cập nhật đơn hàng #{$edit_order_id}" : "Đặt hàng - " . $product['name'];
include 'web/components/head.php';
?>
<body>
<?php include 'web/components/header.php'; ?>
<div class="order_container">
    <form method="POST" action="" class="order-summary" id="orderForm">
        <h2 style="text-align: center; color: #007bff; margin-bottom: 20px;">
            <?php echo $is_editing ? 'CẬP NHẬT ĐƠN HÀNG' : 'THÔNG TIN ĐẶT HÀNG'; ?>
        </h2>
        
        <div class="product-header">
            <div class="product-info">
                <div class="product-image">
                    <img src="<?php echo str_replace('../', '', $product['image']); ?>" alt="<?php echo $product['name']; ?>">
                </div>
                <div class="product-details">
                    <h2 class="product-name"><?php echo $product['name']; ?></h2>
                    <p class="category-name"><?php echo $product['category_name']; ?></p>
                </div>
            </div>
            <div class="product-price" id="unitPrice" data-price="<?php echo $product['price']; ?>">
                <?php echo number_format($product['price'], 0, ',', '.'); ?>₫
            </div>
        </div>

        <div class="form-group quantity-group">
            <label for="quantity">Số lượng</label>
            <input type="number" id="quantity" name="quantity" value="<?php echo $initial_quantity; ?>" min="1" required>
        </div>

        <div class="order-item-summary">
            <?php $initial_subtotal = $product['price'] * $initial_quantity; ?>
            Tạm tính: <span class="order-total" id="subtotal"><?php echo number_format($initial_subtotal, 0, ',', '.'); ?>₫</span>
        </div>

        <div class="customer-info">
            <h3 class="section-title">Thông tin khách hàng</h3>
            <div class="form-row">
                <div class="form-group gender-select">
                    <label>
                        <input type="radio" name="gender" value="male" <?php echo ($form_data['gender'] == 'male') ? 'checked' : ''; ?> required> Anh
                    </label>
                    <label>
                        <input type="radio" name="gender" value="female" <?php echo ($form_data['gender'] == 'female') ? 'checked' : ''; ?>> Chị
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label for="fullname">Họ và Tên</label>
                <input type="text" id="fullname" name="fullname" placeholder="Nhập họ và tên" value="<?php echo htmlspecialchars($form_data['fullname'] ?? $form_data['name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Số điện thoại</label>
                <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại" value="<?php echo htmlspecialchars($form_data['phone']); ?>" required>
            </div>
        </div>

        <div class="shipping-info">
            <div class="form-group">
                <label for="address">Địa chỉ cụ thể</label>
                <input type="text" id="address" name="address" placeholder="Nhập địa chỉ cụ thể" value="<?php echo htmlspecialchars($form_data['address']); ?>" required>
            </div>
            <div class="form-group">
                <label for="note">Ghi chú (nếu có)</label>
                <textarea id="note" name="note" placeholder="Nhập ghi chú"><?php echo htmlspecialchars($initial_note); ?></textarea>
            </div>
        </div>

        <div class="total-section">
            <div class="total-amount">
                Tổng tiền: <span class="total-price" id="totalPrice"><?php echo number_format($initial_subtotal, 0, ',', '.'); ?>₫</span>
            </div>
            
            <?php if (!$is_editing): // Chỉ hiển thị checkbox khi ĐẶT hàng mới ?>
            <div class="terms-and-conditions">
                <label class="checkbox-item">
                    <input type="checkbox" id="terms" name="terms">
                    Tôi đã đọc và đồng ý với điều khoản và điều kiện của website
                </label>
            </div>
            <?php endif; ?>

            <button type="submit" class="checkout-button">
                <?php echo $is_editing ? 'Cập nhật đơn hàng' : 'Tiến hành đặt hàng'; ?>
            </button>
            <?php if ($is_editing): ?>
                <a href="cart.php" class="checkout-button" style="background-color: #6c757d; text-align: center; display: block; margin-top: 10px;">Hủy</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<script>
document.getElementById('quantity').addEventListener('input', function() {
    const price = parseFloat(document.getElementById('unitPrice').dataset.price);
    const quantity = parseInt(this.value) || 1;
    const subtotal = price * quantity;
    // Format tiền Việt Nam Đồng
    const formatted = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(subtotal);

    document.getElementById('subtotal').textContent = formatted;
    document.getElementById('totalPrice').textContent = formatted;
});
</script>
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
            width: 450px;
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
        .quantity-group {
            margin-top: 10px;
        }
        .quantity-group input[type="number"] {
            width: 80px;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-align: center;
        }
    </style>

<?php include 'web/components/footer.php';?>
</body>
</html>
