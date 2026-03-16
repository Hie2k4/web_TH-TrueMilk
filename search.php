<?php
require_once 'config/config.php'; // hoặc file connect.php của bạn

// Lấy từ khóa
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$page_title = "Kết quả tìm kiếm";
include 'web/components/head.php';
?>

<body>
<?php include 'web/components/header.php'; ?>

<div class="container" style="padding: 40px;">
  <h2>Kết quả tìm kiếm cho: <em>"<?php echo htmlspecialchars($q); ?>"</em></h2>
  <hr>

  <?php
  if ($q === '') {
      echo "<p>Vui lòng nhập từ khóa tìm kiếm.</p>";
  } else {
      // Tìm kiếm trong bảng products
      $sql = "SELECT p.*, c.name AS category_name 
              FROM products p 
              JOIN categories c ON p.category_id = c.id
              WHERE p.name LIKE ? OR p.description LIKE ?";

      $stmt = $conn->prepare($sql);
      $search = "%" . $q . "%";
      $stmt->bind_param("ss", $search, $search);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
          echo '<div class="product-grid">';
          while ($row = $result->fetch_assoc()) {
              echo '
              <div class="product-card">
                <a href="product_detail.php?id=' . $row['id'] . '">
                  <img src="' . str_replace("../", "", $row['image']) . '" alt="' . $row['name'] . '">
                  <h3>' . $row['name'] . '</h3>
                  <p>' . number_format($row['price'], 0, ',', '.') . 'đ</p>
                </a>
              </div>';
          }
          echo '</div>';
      } else {
          echo "<p>Không tìm thấy sản phẩm phù hợp.</p>";
      }
  }
  ?>
</div>

<?php include 'web/components/footer.php'; ?>
</body>

<style>
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-top: 20px;
}
.product-card {
  border: 1px solid #eee;
  border-radius: 10px;
  padding: 10px;
  text-align: center;
  background: #fff;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.product-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.product-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 8px;
}
.product-card h3 {
  font-size: 16px;
  margin: 10px 0 4px;
  color: #333;
}
.product-card p {
  color: #0071bc;
  font-weight: bold;
}
</style>

