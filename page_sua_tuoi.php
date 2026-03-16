<?php
 session_start();
 require_once 'config/config.php';

$sql = "SELECT p.* 
        FROM products p
        INNER JOIN categories c ON p.category_id = c.id
        WHERE c.name = 'sữa tươi'
        ORDER BY p.id DESC" ;
$iphones = mysqli_query($conn, $sql);

$page_title = "Sản phẩm iPhone";
include 'web/components/head.php';
?>
<body>
    <!-- header -->
    <?php include 'web/components/header.php'; ?>

     <!-- slidebar -->
    <!-- <div class="slider">
      <div class="slides">
        <img src="web/assets/main/Banner-ngang_TH-1170-x-660-px.jpg" alt="Ảnh 1" class="slide" />
        <img src="web/assets/main/banner_2.png" alt="Ảnh 2" class="slide" />
        <img src="web/assets/main/banner_3.png" alt="Ảnh 3" class="slide" />
      </div>
      <button class="prev" onclick="prevSlide()">❮</button>
      <button class="next" onclick="nextSlide()">❯</button>
    </div> -->

    <!-- product iphone -->
    <div class="sanpham">
      <a href="#">
        <h2>Sữa tươi</h2>
      </a>
      <div class="products">
        <?php foreach ($iphones as $iphone):?>
        <div class="product">
          <a href="product_detail.php?id=<?php echo $iphone['id']; ?>">
            <img src="<?php echo str_replace('../', '', $iphone['image']); ?>" width="240" height="240" />
            <h3><?php echo $iphone['name'];?></h3>
            <span><?php echo number_format($iphone['price'], 0, ',', '.');?>đ</span>
          </a>
        </div>
        <?php endforeach;?>
      </div>
    </div>
    <?php include 'web/components/footer.php';?>
</body>
</html>
    