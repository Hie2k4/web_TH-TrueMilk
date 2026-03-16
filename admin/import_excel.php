<?php
require_once '../config/config.php';

if (isset($_POST['import'])) {
    if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] == 0) {
        $file_name = $_FILES['excel_file']['tmp_name'];
        $extension = pathinfo($_FILES['excel_file']['name'], PATHINFO_EXTENSION);

        if ($extension == 'csv') {
            $file = fopen($file_name, "r");
            $is_header = true;

            while (($row = fgetcsv($file, 10000, ",")) !== FALSE) {
                // Bỏ qua dòng tiêu đề
                if ($is_header) {
                    $is_header = false;
                    continue;
                }

                // Giả sử file CSV có thứ tự cột: name, category_id, price, quantity, description, status
                $name = mysqli_real_escape_string($conn, $row[0]);
                $category_id = mysqli_real_escape_string($conn, $row[1]);
                $price = mysqli_real_escape_string($conn, $row[2]);
                $quantity = mysqli_real_escape_string($conn, $row[3]);
                $description = mysqli_real_escape_string($conn, $row[4]);
                $status = mysqli_real_escape_string($conn, $row[5]);

                $sql = "INSERT INTO products (name, category_id, price, quantity, description, status) 
                        VALUES ('$name', '$category_id', '$price', '$quantity', '$description', '$status')";
                mysqli_query($conn, $sql);
            }

            fclose($file);
            header("Location: products.php?import=success");
            exit;
        } else {
            echo "<script>alert('Chỉ hỗ trợ file CSV. Hãy lưu Excel dưới dạng .csv trước khi tải lên!');window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Vui lòng chọn file Excel để nhập!');window.history.back();</script>";
    }
}
?>
