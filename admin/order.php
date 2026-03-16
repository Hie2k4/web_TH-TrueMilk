<?php
session_start();
require_once '../config/config.php';

// **KHUYẾN NGHỊ:** Bỏ comment đoạn kiểm tra đăng nhập khi đưa vào môi trường thực tế
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// --- Xử lý nút hủy ---
if (isset($_GET['cancel'])) {
    header("Location: order.php");
    exit;
}

// --- Xử lý lấy thông tin đơn hàng cần sửa (Dùng Prepared Statement) ---
$edit_order = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    // Lấy thông tin đơn hàng với JOIN
    $sql_edit = "SELECT o.*, c.name AS customer_name, p.name AS product_name 
                 FROM orders o
                 LEFT JOIN customers c ON o.customer_id = c.id
                 LEFT JOIN products p ON o.product_id = p.id 
                 WHERE o.id = ?";
    
    // Chuẩn bị và thực thi truy vấn
    $stmt_edit = mysqli_prepare($conn, $sql_edit);
    mysqli_stmt_bind_param($stmt_edit, "i", $edit_id);
    mysqli_stmt_execute($stmt_edit);
    $result_edit = mysqli_stmt_get_result($stmt_edit);
    $edit_order = mysqli_fetch_assoc($result_edit);
    mysqli_stmt_close($stmt_edit);
}

// --- Xử lý cập nhật trạng thái đơn hàng (Dùng Prepared Statement) ---
if (isset($_POST['edit_submit']) && isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id = $_GET['edit'];
    $status = $_POST['status'];
    
    // Câu truy vấn UPDATE
    $sql_update = "UPDATE orders SET status = ? WHERE id = ?";
    
    // Chuẩn bị và thực thi truy vấn
    $stmt_update = mysqli_prepare($conn, $sql_update);
    // Bắt buộc phải xác thực $status hợp lệ trước khi bind
    // 's' cho status (string), 'i' cho id (integer)
    if ($stmt_update) {
        mysqli_stmt_bind_param($stmt_update, "si", $status, $id);
        $result_update = mysqli_stmt_execute($stmt_update);

        if ($result_update) {
            include 'components/alert_success.php';
            echo "<script>showSuccessAlert('Cập nhật đơn hàng thành công!');</script>";
            // Chuyển hướng để loại bỏ tham số 'edit' khỏi URL
            header("Location: order.php");
            exit;
        } else {
            include 'components/alert_danger.php';
            echo "<script>showDangerAlert('Cập nhật đơn hàng thất bại: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt_update);
    } else {
        include 'components/alert_danger.php';
        echo "<script>showDangerAlert('Lỗi chuẩn bị truy vấn cập nhật: " . mysqli_error($conn) . "');</script>";
    }
}

// --- Xử lý xóa đơn hàng (Dùng Prepared Statement) ---
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id_delete = $_GET['delete'];
    
    $sql_delete = "DELETE FROM orders WHERE id = ?";
    
    // Chuẩn bị và thực thi truy vấn
    $stmt_delete = mysqli_prepare($conn, $sql_delete);
    if ($stmt_delete) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id_delete);
        $result_delete = mysqli_stmt_execute($stmt_delete);

        if ($result_delete) {
            include 'components/alert_success.php';
            echo "<script>showSuccessAlert('Xóa đơn hàng thành công!');</script>";
        } else {
            include 'components/alert_danger.php';
            echo "<script>showDangerAlert('Xóa đơn hàng thất bại: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt_delete);
    } else {
        include 'components/alert_danger.php';
        echo "<script>showDangerAlert('Lỗi chuẩn bị truy vấn xóa: " . mysqli_error($conn) . "');</script>";
    }
}

// --- Lấy danh sách đơn hàng (Không cần Prepared Statement vì không có đầu vào user) ---
$sql_list = "SELECT o.*, c.name as customer_name, p.name as product_name 
        FROM orders o
        LEFT JOIN customers c ON o.customer_id = c.id
        LEFT JOIN products p ON o.product_id = p.id 
        ORDER BY o.created_at DESC";
$orders = mysqli_query($conn, $sql_list);

$page_title = "Quản lý đơn hàng";
?>

<?php include 'components/head.php'; ?>
<body>
    <div class="container">
        <?php include 'components/menubar.php'; ?>

        <div class="main-content">
            <?php include 'components/header.php'; ?>

            <div class="content">
                <?php if ($edit_order): // Sử dụng biến $edit_order đã lấy được ?>
                <div class="form-container">
                    <h2>Cập nhật trạng thái đơn hàng #<?php echo htmlspecialchars($edit_order['id']); ?></h2>
                    <form method="POST" action="order.php?edit=<?php echo htmlspecialchars($edit_order['id']); ?>">
                        <div class="form-group">
                            <label for="status">Trạng thái đơn hàng</label>
                            <select id="status" name="status" required>
                                <option value="pending" <?php echo ($edit_order['status'] == 'pending') ? 'selected' : ''; ?>>
                                    Chờ xử lý
                                </option> 
                                <option value="processing" <?php echo ($edit_order['status'] == 'processing') ? 'selected' : ''; ?>>
                                    Đang xử lý
                                </option> 
                                <option value="shipping" <?php echo ($edit_order['status'] == 'shipping') ? 'selected' : ''; ?>>
                                    Đang giao hàng
                                </option>
                                <option value="completed" <?php echo ($edit_order['status'] == 'completed') ? 'selected' : ''; ?>>
                                    Đã hoàn thành
                                </option>
                                <option value="cancelled" <?php echo ($edit_order['status'] == 'cancelled') ? 'selected' : ''; ?>>
                                    Đã hủy
                                </option> 
                            </select>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" name="edit_submit" class="btn btn-primary">Cập nhật</button>
                            <a href="order.php" class="btn btn-secondary">Hủy</a>
                        </div>
                    </form>
                </div>
                <?php endif; ?>

                <div class="table-container">
                    <div class="table-header">
                        <h1>Danh sách đơn hàng</h1>
                        <div class="table-actions">
                            <input type="text" id="searchInput" placeholder="Tìm kiếm...">
                        </div>
                    </div>
                    
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Khách hàng</th>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Tổng tiền</th>
                                <th>Địa chỉ</th>
                             
                                <th>Số điện thoại</th>
                                <th>Trạng thái</th>
                                <th>Ngày đặt</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo htmlspecialchars($order['fullname']); ?></td> 
                                <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                                <td><?php echo htmlspecialchars($order['quantity']); ?></td> 
                                <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?>đ</td>
                                <td><?php echo htmlspecialchars($order['address']); ?></td>
                               
                                <td><?php echo htmlspecialchars($order['phone']); ?></td>
                                <td>
                                    <span class="status <?php echo htmlspecialchars($order['status']); ?>">
                                        <?php
                                        switch($order['status']) {
                                            case 'pending':
                                                echo 'Chờ xử lý';
                                                break;
                                            case 'processing':
                                                echo 'Đang xử lý';
                                                break;
                                            case 'shipping':
                                                echo 'Đang giao hàng';
                                                break;
                                            case 'completed':
                                                echo 'Đã hoàn thành';
                                                break;
                                            case 'cancelled':
                                                echo 'Đã hủy';
                                                break;
                                            // Trường hợp $order['status'] là 'confirmed'
                                            case 'confirmed': 
                                                echo 'Đã xác nhận';
                                                break;
                                            default:
                                                echo 'Không xác định';
                                        }
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="order.php?edit=<?php echo htmlspecialchars($order['id']); ?>" class="btn btn-edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="order.php?delete=<?php echo htmlspecialchars($order['id']); ?>" 
                                        class="btn btn-delete"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng #<?php echo htmlspecialchars($order['id']); ?> này?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<style>
    /* Styles cho trạng thái đơn hàng */
    .status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
        text-align: center;
        display: inline-block;
        min-width: 120px;
    }

    .status.pending {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
    }

    /* Thêm style cho trạng thái processing */
    .status.processing {
        background-color: #cce5ff;
        color: #004085;
        border: 1px solid #b8daff;
    }

    /* Giữ lại confirmed style nếu bạn muốn dùng trạng thái này */
    .status.confirmed { 
        background-color: #d1ecf1; /* Một màu xanh nhẹ khác */
        color: #0c5460;
        border: 1px solid #bee5eb;
    }

    .status.shipping {
        background-color: #e2e3ff;
        color: #2c2e7f;
        border: 1px solid #d4d6ff;
    }

    .status.completed {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status.cancelled {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>