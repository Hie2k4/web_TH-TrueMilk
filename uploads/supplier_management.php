<?php
session_start();
require_once '../config/config.php'; // Giả định file config/config.php chứa kết nối CSDL $conn

// Lấy hành động hiện tại: list (mặc định), create, edit, delete, save
$action = $_REQUEST['action'] ?? 'list';
$supplier_id = $_REQUEST['id'] ?? $_POST['supplier_id'] ?? null;

$alert_message = '';
$alert_type = '';
if (isset($_SESSION['message'])) {
    $alert_message = $_SESSION['message'];
    $alert_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// ====================================================================
// A. XỬ LÝ LOGIC (HANDLER)
// ====================================================================

// --- Hàm chuyển hướng sau khi xử lý ---
function redirect_with_message($message, $type, $location = 'supplier_management.php?action=list') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: " . $location);
    exit;
}

// --- XỬ LÝ THÊM/SỬA (SAVE ACTION) ---
if ($action == 'save' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $contact_person = mysqli_real_escape_string($conn, $_POST['contact_person'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    $tax_code = mysqli_real_escape_string($conn, $_POST['tax_code'] ?? '');
    $status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'active');

    if (empty($name)) {
        // Giữ nguyên action để người dùng có thể sửa ngay trên form
        $location = $supplier_id ? "supplier_management.php?action=edit&id=" . $supplier_id : "supplier_management.php?action=create";
        redirect_with_message("Tên Nhà cung cấp không được để trống.", "danger", $location);
    }
    
    if ($supplier_id) {
        // Cập nhật (Update)
        $sql = "UPDATE suppliers SET 
                    name = ?, contact_person = ?, phone = ?, email = ?, 
                    address = ?, tax_code = ?, status = ?
                WHERE supplier_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'sssssssi', $name, $contact_person, $phone, $email, $address, $tax_code, $status, $supplier_id);
        $message_success = "Cập nhật Nhà cung cấp **" . htmlspecialchars($name) . "** thành công!";
        $message_fail = "Lỗi khi cập nhật Nhà cung cấp: ";
    } else {
        // Thêm mới (Create)
        $sql = "INSERT INTO suppliers (name, contact_person, phone, email, address, tax_code, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'sssssss', $name, $contact_person, $phone, $email, $address, $tax_code, $status);
        $message_success = "Thêm Nhà cung cấp **" . htmlspecialchars($name) . "** thành công!";
        $message_fail = "Lỗi khi thêm Nhà cung cấp: ";
    }
    
    if (mysqli_stmt_execute($stmt)) {
        redirect_with_message($message_success, "success");
    } else {
        redirect_with_message($message_fail . mysqli_error($conn), "danger");
    }
    mysqli_stmt_close($stmt);
}


// --- XỬ LÝ XÓA (DELETE ACTION) ---
if ($action == 'delete' && $supplier_id) {
    // Xóa vật lý (Physical Delete)
    $sql = "DELETE FROM suppliers WHERE supplier_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $supplier_id);
    
    if (mysqli_stmt_execute($stmt)) {
        redirect_with_message("Xóa Nhà cung cấp có ID **" . $supplier_id . "** thành công!", "success");
    } else {
        // Lỗi thường là do ràng buộc khóa ngoại
        redirect_with_message("Lỗi khi xóa Nhà cung cấp. Có thể Nhà cung cấp này đang liên kết với các sản phẩm. (" . mysqli_error($conn) . ")", "danger");
    }
    mysqli_stmt_close($stmt);
}


// ====================================================================
// B. HIỂN THỊ GIAO DIỆN (VIEW)
// ====================================================================

// --- Giao diện Form Thêm/Sửa ---
if ($action == 'create' || $action == 'edit') {
    $page_title = $action == 'create' ? "Thêm Nhà cung cấp" : "Chỉnh sửa Nhà cung cấp";
    $supplier = [
        'supplier_id' => null, 'name' => '', 'contact_person' => '', 'phone' => '', 
        'email' => '', 'address' => '', 'tax_code' => '', 'status' => 'active'
    ];
    $is_editing = $action == 'edit';

    if ($is_editing && $supplier_id) {
        $sql = "SELECT * FROM suppliers WHERE supplier_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $supplier_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $supplier = mysqli_fetch_assoc($result);
        } else {
            redirect_with_message("Không tìm thấy nhà cung cấp này.", "danger");
        }
    }
    
    // BẮT ĐẦU HIỂN THỊ HTML FORM
    require_once 'components/head.php';
    ?>
    <body>
        <div class="container"> <?php require_once 'components/menubar.php'; ?>
            <div class="main-content">
                <?php require_once 'components/header.php'; ?>
                
                <div class="content"> <?php 
                    // Hiển thị alert
                    if ($alert_message) {
                        if ($alert_type == 'success') {
                            require_once 'components/alert_success.php'; 
                            echo "<script>showSuccessAlert('".addslashes($alert_message)."');</script>";
                        } else if ($alert_type == 'danger') {
                            require_once 'components/alert_danger.php'; 
                            echo "<script>showDangerAlert('".addslashes($alert_message)."');</script>";
                        }
                    }
                    ?>
    
                    <div class="form-container">
                        <h2><?php echo $page_title; ?></h2>
                        <form action="supplier_management.php" method="POST">
                            <input type="hidden" name="supplier_id" value="<?php echo $supplier['supplier_id']; ?>">
                            <input type="hidden" name="action" value="save">
                            
                            <div class="form-group">
                                <label for="name">Tên Nhà cung cấp <span style="color: red;">*</span></label>
                                <input type="text" id="name" name="name" required 
                                       value="<?php echo htmlspecialchars($supplier['name']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_person">Người liên hệ</label>
                                <input type="text" id="contact_person" name="contact_person" 
                                       value="<?php echo htmlspecialchars($supplier['contact_person']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Số điện thoại</label>
                                <input type="text" id="phone" name="phone" 
                                       value="<?php echo htmlspecialchars($supplier['phone']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($supplier['email']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="address">Địa chỉ</label>
                                <input type="text" id="address" name="address" 
                                       value="<?php echo htmlspecialchars($supplier['address']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="tax_code">Mã số thuế</label>
                                <input type="text" id="tax_code" name="tax_code" 
                                       value="<?php echo htmlspecialchars($supplier['tax_code']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="status">Trạng thái</label>
                                <select id="status" name="status">
                                    <option value="active" <?php echo $supplier['status'] == 'active' ? 'selected' : ''; ?>>Đang hoạt động</option>
                                    <option value="inactive" <?php echo $supplier['status'] == 'inactive' ? 'selected' : ''; ?>>Ngừng hợp tác</option>
                                </select>
                            </div>
                            
                            <div class="form-actions">
                                <a href="supplier_management.php?action=list" class="btn btn-secondary">Hủy</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> <?php echo $is_editing ? 'Cập nhật' : 'Thêm mới'; ?>
                                </button>
                            </div>
                        </form>
                    </div> </div> </div> </div> </body>
    </html>
    <?php
    // Dừng xử lý sau khi hiển thị form
    exit;
}


// --- Giao diện Danh sách (LIST VIEW) ---
if ($action == 'list') {
    $page_title = "Quản lý Nhà cung cấp";
    $search_term = $_GET['search'] ?? '';

    // Xây dựng câu truy vấn
    $sql = "SELECT * FROM suppliers";
    $where = [];
    $params = [];
    $types = '';

    // Xử lý tìm kiếm
    if (!empty($search_term)) {
        $where[] = "name LIKE ?";
        $params[] = "%" . $search_term . "%";
        $types .= 's';
    }

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }
    
    $sql .= " ORDER BY supplier_id DESC"; // Sắp xếp theo ID mới nhất

    // Chuẩn bị và thực thi truy vấn
    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $suppliers = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);

    // BẮT ĐẦU HIỂN THỊ HTML LIST
    require_once 'components/head.php';
    ?>
    <body>
        <div class="container"> <?php require_once 'components/menubar.php'; ?>
            <div class="main-content">
                <?php require_once 'components/header.php'; ?>

                <div class="content"> <?php 
                    // Hiển thị alert
                    if ($alert_message) {
                        if ($alert_type == 'success') {
                            require_once 'components/alert_success.php'; 
                            echo "<script>showSuccessAlert('".addslashes($alert_message)."');</script>";
                        } else if ($alert_type == 'danger') {
                            require_once 'components/alert_danger.php'; 
                            echo "<script>showDangerAlert('".addslashes($alert_message)."');</script>";
                        }
                    }
                    ?>
                
                    <div class="table-container">
                        
                        <div class="table-actions">
                            <a href="supplier_management.php?action=create" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Thêm mới
                            </a>
                            <form method="GET" action="supplier_management.php" class="search-form">
                                <input type="hidden" name="action" value="list">
                                <input type="text" name="search" placeholder="Tìm kiếm theo tên..." 
                                       value="<?php echo htmlspecialchars($search_term); ?>">
                                <button type="submit" class="btn btn-secondary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </form>
                        </div>
                        <h2>Danh sách Nhà cung cấp</h2>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tên Nhà cung cấp</th>
                                    <th>Người liên hệ</th>
                                    <th>Số điện thoại</th>
                                    <th>Email</th>
                                    <th>Mã số thuế</th>
                                    <th>Trạng thái</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($suppliers)): ?>
                                    <?php foreach ($suppliers as $supplier): ?>
                                        <tr>
                                            <td><?php echo $supplier['supplier_id']; ?></td>
                                            <td><?php echo htmlspecialchars($supplier['name']); ?></td>
                                            <td><?php echo htmlspecialchars($supplier['contact_person']); ?></td>
                                            <td><?php echo htmlspecialchars($supplier['phone']); ?></td>
                                            <td><?php echo htmlspecialchars($supplier['email']); ?></td>
                                            <td><?php echo htmlspecialchars($supplier['tax_code']); ?></td>
                                            <td>
                                                <span class="status <?php echo $supplier['status']; ?>">
                                                    <?php echo $supplier['status'] == 'active' ? 'Đang hoạt động' : 'Ngừng hợp tác'; ?>
                                                </span>
                                            </td>
                                            <td class="table-actions">
                                                <a href="supplier_management.php?action=edit&id=<?php echo $supplier['supplier_id']; ?>" 
                                                   class="btn btn-edit" 
                                                   title="Chỉnh sửa">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="supplier_management.php?action=delete&id=<?php echo $supplier['supplier_id']; ?>" 
                                                   class="btn btn-delete" 
                                                   title="Xóa"
                                                   onclick="return confirm('Bạn có chắc chắn muốn xóa nhà cung cấp <?php echo htmlspecialchars($supplier['name']); ?> không? \nThao tác này không thể hoàn tác.');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8">Không tìm thấy nhà cung cấp nào.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div> </div> </div> </div> </body>
    </html>
    <?php
    exit;
}

// Xử lý trường hợp action không tồn tại và chưa được xử lý ở trên
if (!in_array($action, ['list', 'create', 'edit', 'save', 'delete'])) {
    redirect_with_message("Hành động không xác định.", "danger");
}

?>