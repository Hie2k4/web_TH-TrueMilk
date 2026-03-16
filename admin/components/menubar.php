<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<head>
    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
/>
<div class="sidebar">
    <div class="logo">
        <h2>Admin Panel</h2>
    </div>
    <ul class="nav-links">
        <li <?php echo $current_page == 'index.php' ? 'class="active"' : ''; ?>>
            <a href="index.php">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li <?php echo $current_page == 'categories.php' ? 'class="active"' : ''; ?>>
            <a href="categories.php">
                <i class="fas fa-list"></i>
                <span>Quản lý danh mục</span>
            </a>
        </li>
        <li <?php echo $current_page == 'products.php' ? 'class="active"' : ''; ?>>
            <a href="products.php">
                <i class="fas fa-box"></i>
                <span>Quản lý sản phẩm</span>
            </a>
        </li>
        <li <?php echo $current_page == 'news.php' ? 'class="active"' : ''; ?>>
            <a href="news.php">
                <i class="fas fa-newspaper"></i>
                <span>Quản lý tin tức</span>
            </a>
        </li>
        <li <?php echo $current_page == 'customers.php' ? 'class="active"' : ''; ?>>
            <a href="customers.php">
                <i class="fas fa-users"></i>
                <span>Quản lý khách hàng</span>
            </a>
        </li>
        <li <?php echo $current_page == 'order.php' ? 'class="active"' : ''; ?>>
            <a href="order.php">
                <i class="fas fa-shopping-cart"></i>
                <span>Quản lý đơn hàng</span>
            </a>
        </li>
        <li <?php echo $current_page == 'review.php' ? 'class="active"' : ''; ?>>
            <a href="review.php">
                <i class="fa-solid fa-comment"></i>
                <span>Quản lý đánh giá</span>
            </a>
        </li>
        <li <?php echo $current_page == 'supplier_management.php' ? 'class="active"' : ''; ?>>
            <a href="supplier_management.php">
               <i class="fas fa-shopping-cart"></i>
                <span>Quản lý nhà cung cấp</span>
            </a>
        </li>
        <li <?php echo $current_page == 'employee_management.php' ? 'class="active"' : ''; ?>>
            <a href="employee_management.php">
               <i class="fa-solid fa-address-card"></i>
                <span>Quản lý nhân viên</span>
            </a>
        </li>
        <li <?php echo $current_page == 'review.php' ? 'class="active"' : ''; ?>></li>
    </ul>
</div>