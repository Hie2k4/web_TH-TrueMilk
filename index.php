<?php 
  session_start();
  require_once 'config/config.php';

  $page_title = "Trang chủ";
  include 'web/components/head.php';
?>
<body>
  <?php include 'web/components/header.php'; ?>

  <!-- slidebar -->
  <div class="slider">
    <div class="slides">
      <img src="web/assets/main/Banner-ngang_TH-1170-x-660-px.jpg" alt="Ảnh 1" class="slide" />
      <img src="web/assets/main/banner_2.png" alt="Ảnh 2" class="slide" />
      <img src="web/assets/main/banner_3.png" alt="Ảnh 3" class="slide" />
    </div>
    <button class="prev" onclick="prevSlide()">❮</button>
    <button class="next" onclick="nextSlide()">❯</button>
  </div>
  <div>
    <h1>Sản phẩm</h1>
  </div>

  <?php
  // Lấy danh sách các danh mục
  $categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC");

  // Lặp qua từng danh mục để hiển thị sản phẩm
  while ($category = mysqli_fetch_assoc($categories)) {
      $cat_name = $category['name'];
      $cat_id = $category['id'];
      
      // Lấy sản phẩm thuộc danh mục này
      $sql = "SELECT * FROM products WHERE category_id = $cat_id ORDER BY id DESC LIMIT 4";
      $products = mysqli_query($conn, $sql);
  ?>
  
  <div class="sanpham">
    <a href="#">
      <h2><?php echo htmlspecialchars(ucfirst($cat_name)); ?></h2>
    </a>
    <div class="products">
      <?php while ($product = mysqli_fetch_assoc($products)) { ?>
        <div class="product">
          <a href="product_detail.php?id=<?php echo $product['id']; ?>">
            <img src="<?php echo str_replace('../', '', $product['image']); ?>" width="240" height="240" />
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <span><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</span>
          </a>
        </div>
      <?php } ?>
    </div>
    
  </div>
  

  <?php } // kết thúc vòng lặp danh mục ?>

  <div class="banner">
    <img src="web/assets/main/Banner_TH-MILK-Canh-dong-huong-duong.jpg" width="100%" height="100%" />
  </div>

  <!-- footer -->
  <?php include 'web/components/footer.php'; ?>
  <script src="web/js/script.js"></script>
</body>
</html>
