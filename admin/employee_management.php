<?php
session_start();
require_once '../config/config.php'; // Kết nối CSDL ($conn)

// Lấy hành động
$action = $_REQUEST['action'] ?? 'list';
$maNhanVien = $_REQUEST['id'] ?? $_POST['maNhanVien'] ?? null;

// Thông báo session
$alert_message = $_SESSION['message'] ?? '';
$alert_type = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);

// --- Hàm redirect ---
function redirect_with_message($message, $type, $location = 'employee_management.php?action=list') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: " . $location);
    exit;
}

// ====================================================================
// A. XỬ LÝ LOGIC
// ====================================================================

// --- Lưu (thêm/sửa) ---
if ($action == 'save' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $maNhanVien = trim($_POST['maNhanVien']);
    $tenNhanVien = trim($_POST['tenNhanVien']);
    $soDienThoai = trim($_POST['soDienThoai']);
    $email = trim($_POST['email']);
    $diaChi = trim($_POST['diaChi']);
    $ngaySinh = $_POST['ngaySinh'] ?: null;
    $luongCoBan = $_POST['luongCoBan'] ?: 0;
    $phuCap = $_POST['phuCap'] ?: 0;

    if (empty($maNhanVien) || empty($tenNhanVien)) {
        $location = $maNhanVien ? "employee_management.php?action=edit&id=" . urlencode($maNhanVien) : "employee_management.php?action=create";
        redirect_with_message("Mã và Tên nhân viên không được để trống!", "danger", $location);
    }

    // Kiểm tra tồn tại
    $check_sql = "SELECT maNhanVien FROM nhanvien WHERE maNhanVien = ?";
    $stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt, 's', $maNhanVien);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $exists = mysqli_num_rows($result) > 0;
    mysqli_stmt_close($stmt);

    if ($exists) {
        // Cập nhật
        $sql = "UPDATE nhanvien SET tenNhanVien=?, soDienThoai=?, email=?, diaChi=?, ngaySinh=?, luongCoBan=?, phuCap=? WHERE maNhanVien=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'sssssdss', $tenNhanVien, $soDienThoai, $email, $diaChi, $ngaySinh, $luongCoBan, $phuCap, $maNhanVien);
        $msg_success = "Cập nhật thông tin nhân viên $tenNhanVien thành công!";
        $msg_fail = "Lỗi khi cập nhật: ";
    } else {
        // Thêm mới
        $sql = "INSERT INTO nhanvien (maNhanVien, tenNhanVien, soDienThoai, email, diaChi, ngaySinh, luongCoBan, phuCap)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssssssdd', $maNhanVien, $tenNhanVien, $soDienThoai, $email, $diaChi, $ngaySinh, $luongCoBan, $phuCap);
        $msg_success = "Thêm nhân viên $tenNhanVien thành công!";
        $msg_fail = "Lỗi khi thêm mới: ";
    }

    if (mysqli_stmt_execute($stmt)) {
redirect_with_message($msg_success, "success");
    } else {
        redirect_with_message($msg_fail . mysqli_error($conn), "danger");
    }
    mysqli_stmt_close($stmt);
}

// --- Xóa ---
if ($action == 'delete' && $maNhanVien) {
    $sql = "DELETE FROM nhanvien WHERE maNhanVien = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $maNhanVien);

    if (mysqli_stmt_execute($stmt)) {
        redirect_with_message("Đã xóa nhân viên có mã $maNhanVien thành công!", "success");
    } else {
        redirect_with_message("Không thể xóa nhân viên này. (" . mysqli_error($conn) . ")", "danger");
    }
    mysqli_stmt_close($stmt);
}

// ====================================================================
// B. HIỂN THỊ GIAO DIỆN
// ====================================================================

// --- Form thêm/sửa ---
if ($action == 'create' || $action == 'edit') {
    $is_edit = ($action == 'edit');
    $nhanvien = [
        'maNhanVien' => '', 'tenNhanVien' => '', 'soDienThoai' => '',
        'email' => '', 'diaChi' => '', 'ngaySinh' => '', 'luongCoBan' => '', 'phuCap' => ''
    ];

    if ($is_edit && $maNhanVien) {
        $sql = "SELECT * FROM nhanvien WHERE maNhanVien = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 's', $maNhanVien);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($result && mysqli_num_rows($result) > 0) {
            $nhanvien = mysqli_fetch_assoc($result);
        } else {
            redirect_with_message("Không tìm thấy nhân viên này.", "danger");
        }
        mysqli_stmt_close($stmt);
    }

    require_once 'components/head.php';
?>
<body>
<div class="container"><?php require_once 'components/menubar.php'; ?>
    <div class="main-content">
        <?php require_once 'components/header.php'; ?>
        <div class="content">
            <?php if ($alert_message): ?>
                <div class="alert alert-<?php echo $alert_type; ?>"><?php echo $alert_message; ?></div>
            <?php endif; ?>

            <div class="form-container">
                <h2><?php echo $is_edit ? 'Chỉnh sửa nhân viên' : 'Thêm nhân viên mới'; ?></h2>
                <form action="employee_management.php" method="POST">
                    <input type="hidden" name="action" value="save">

                    <div class="form-group">
                        <label>Mã nhân viên *</label>
                        <input type="text" name="maNhanVien" value="<?php echo htmlspecialchars($nhanvien['maNhanVien']); ?>" <?php echo $is_edit ? 'readonly' : ''; ?> required>
                    </div>

                    <div class="form-group">
                        <label>Tên nhân viên *</label>
                        <input type="text" name="tenNhanVien" value="<?php echo htmlspecialchars($nhanvien['tenNhanVien']); ?>" required>
                    </div>
<div class="form-group">
                        <label>Số điện thoại</label>
                        <input type="text" name="soDienThoai" value="<?php echo htmlspecialchars($nhanvien['soDienThoai']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($nhanvien['email']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Địa chỉ</label>
                        <input type="text" name="diaChi" value="<?php echo htmlspecialchars($nhanvien['diaChi']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Ngày sinh</label>
                        <input type="date" name="ngaySinh" value="<?php echo htmlspecialchars($nhanvien['ngaySinh']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Lương cơ bản</label>
                        <input type="number" step="0.01" name="luongCoBan" value="<?php echo htmlspecialchars($nhanvien['luongCoBan']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Phụ cấp</label>
                        <input type="number" step="0.01" name="phuCap" value="<?php echo htmlspecialchars($nhanvien['phuCap']); ?>">
                    </div>

                    <div class="form-actions">
                        <a href="employee_management.php?action=list" class="btn btn-secondary">Hủy</a>
                        <button type="submit" class="btn btn-primary"><?php echo $is_edit ? 'Cập nhật' : 'Thêm mới'; ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
<?php
exit;
}

// --- Danh sách nhân viên ---
if ($action == 'list') {
    $search = $_GET['search'] ?? '';
    $sql = "SELECT * FROM nhanvien";
    $params = [];
    $types = '';

    if (!empty($search)) {
        $sql .= " WHERE tenNhanVien LIKE ?";
        $params[] = "%" . $search . "%";
        $types .= 's';
    }

    $sql .= " ORDER BY maNhanVien DESC";
    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $employees = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);

    require_once 'components/head.php';
?>
<body>
<div class="container"><?php require_once 'components/menubar.php'; ?>
    <div class="main-content">
        <?php require_once 'components/header.php'; ?>
        <div class="content">
            <?php if ($alert_message): ?>
                <div class="alert alert-<?php echo $alert_type; ?>"><?php echo $alert_message; ?></div>
<?php endif; ?>

            <div class="table-container">
                <div class="table-actions">
                    <a href="employee_management.php?action=create" class="btn btn-primary">+ Thêm mới</a>
                    <form method="GET" action="employee_management.php" class="search-form">
                        <input type="hidden" name="action" value="list">
                        <input type="text" name="search" placeholder="Tìm theo tên..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-secondary">Tìm kiếm</button>
                    </form>
                </div>

                <h2>Danh sách nhân viên</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mã NV</th>
                            <th>Tên nhân viên</th>
                            <th>Số điện thoại</th>
                            <th>Email</th>
                            <th>Ngày sinh</th>
                            <th>Lương cơ bản</th>
                            <th>Phụ cấp</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($employees)): ?>
                            <?php foreach ($employees as $nv): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($nv['maNhanVien']); ?></td>
                                    <td><?php echo htmlspecialchars($nv['tenNhanVien']); ?></td>
                                    <td><?php echo htmlspecialchars($nv['soDienThoai']); ?></td>
                                    <td><?php echo htmlspecialchars($nv['email']); ?></td>
                                    <td><?php echo htmlspecialchars($nv['ngaySinh']); ?></td>
                                    <td><?php echo htmlspecialchars($nv['luongCoBan']); ?></td>
                                    <td><?php echo htmlspecialchars($nv['phuCap']); ?></td>
                                    <td>
                                        <a href="employee_management.php?action=edit&id=<?php echo urlencode($nv['maNhanVien']); ?>" class="btn btn-edit">Sửa</a>
                                        <a href="employee_management.php?action=delete&id=<?php echo urlencode($nv['maNhanVien']); ?>" class="btn btn-delete" onclick="return confirm('Bạn có chắc muốn xóa nhân viên <?php echo htmlspecialchars($nv['tenNhanVien']); ?> không?');">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8">Không có nhân viên nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
</div>
    </div>
</div>
</body>
</html>
<?php
exit;
}
?>