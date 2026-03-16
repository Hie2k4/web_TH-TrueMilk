<?php
session_start();
require_once '../config/config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
$page_title = "Trang quản lý";

function getCount($conn, $table_name) {
    $sql = "SELECT COUNT(*) AS total FROM " . mysqli_real_escape_string($conn, $table_name);
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $data = mysqli_fetch_assoc($result);
        return $data['total'];
    }
    return 0;
}

// Lấy số lượng cụ thể
$total_categories = getCount($conn, 'categories');
$total_products = getCount($conn, 'products');
$total_news = getCount($conn, 'news');
$total_customers = getCount($conn, 'customers');

// =================== THỐNG KÊ DOANH THU ===================

// Doanh thu hôm nay
$sql_today = "SELECT 
                SUM(total_amount) AS revenue_today,
                COUNT(DISTINCT customer_id) AS customers_today
              FROM orders
              WHERE DATE(created_at) = CURDATE()
                AND status = 'completed'";
$today = mysqli_fetch_assoc(mysqli_query($conn, $sql_today));

// Doanh thu tháng này
$sql_month = "SELECT 
                SUM(total_amount) AS revenue_month,
                COUNT(DISTINCT customer_id) AS customers_month
              FROM orders
              WHERE MONTH(created_at) = MONTH(CURDATE())
                AND YEAR(created_at) = YEAR(CURDATE())
                AND status = 'completed'";
$month = mysqli_fetch_assoc(mysqli_query($conn, $sql_month));

// Doanh thu năm nay
$sql_year = "SELECT 
                SUM(total_amount) AS revenue_year,
                COUNT(DISTINCT customer_id) AS customers_year
              FROM orders
              WHERE YEAR(created_at) = YEAR(CURDATE())
                AND status = 'completed'";
$year = mysqli_fetch_assoc(mysqli_query($conn, $sql_year));

// Biểu đồ doanh thu theo tháng
$sql_chart = "SELECT 
                MONTH(created_at) AS month,
                SUM(total_amount) AS total
              FROM orders
              WHERE YEAR(created_at) = YEAR(CURDATE())
                AND status = 'completed'
              GROUP BY MONTH(created_at)
              ORDER BY MONTH(created_at)";
$result_chart = mysqli_query($conn, $sql_chart);

$months = [];
$revenues = [];
while ($row = mysqli_fetch_assoc($result_chart)) {
    $months[] = $row['month'];
    $revenues[] = $row['total'];
}
// =================== THỐNG KÊ ĐÁNH GIÁ ===================

// Tổng số đánh giá
$sql_total_reviews = "SELECT COUNT(*) AS total_reviews FROM product_reviews";
$total_reviews = mysqli_fetch_assoc(mysqli_query($conn, $sql_total_reviews));

// Trung bình sao
$sql_avg_rating = "SELECT ROUND(AVG(rating), 1) AS avg_rating FROM product_reviews";
$avg_rating = mysqli_fetch_assoc(mysqli_query($conn, $sql_avg_rating));

// Sản phẩm có nhiều đánh giá nhất
$sql_top_product = "SELECT p.name, COUNT(r.id) AS review_count
                    FROM product_reviews r
                    INNER JOIN products p ON r.product_id = p.id
                    GROUP BY p.id
                    ORDER BY review_count DESC
                    LIMIT 1";
$top_product = mysqli_fetch_assoc(mysqli_query($conn, $sql_top_product));

// Khách hàng đánh giá nhiều nhất
$sql_top_customer = "SELECT c.name, COUNT(r.id) AS review_count
                     FROM product_reviews r
                     INNER JOIN customers c ON r.customer_id = c.id
                     GROUP BY c.id
                     ORDER BY review_count DESC
                     LIMIT 1";
$top_customer = mysqli_fetch_assoc(mysqli_query($conn, $sql_top_customer));

// Thống kê phân bố sao (1–5)
$sql_star_distribution = "
    SELECT rating, COUNT(*) AS count 
    FROM product_reviews 
    GROUP BY rating 
    ORDER BY rating DESC";
$result_star = mysqli_query($conn, $sql_star_distribution);

$star_labels = [];
$star_counts = [];
while ($row = mysqli_fetch_assoc($result_star)) {
    $star_labels[] = $row['rating'] . '★';
    $star_counts[] = $row['count'];
}

?>


<?php include 'components/head.php'; ?>
<body>
  <div class="container">
    <!-- Sidebar -->
    <?php include 'components/menubar.php';?>

    <!-- Main Content -->
    <div class="main-content">
      <?php include 'components/header.php';?>

      <div class="content">
        <!-- ==================== THỐNG KÊ TỔNG QUAN ==================== -->
        <h2 style="margin-top:20px;">📦 Thống kê tổng quan</h2>
        <div class="cards">
          <div class="card">
            <div class="card-icon"><i class="fas fa-list"></i></div>
            <div class="card-info">
              <h3>Danh mục</h3>
              <p><?php echo number_format($total_categories) ?></p>
            </div>
          </div>

          <div class="card">
            <div class="card-icon"><i class="fas fa-box"></i></div>
            <div class="card-info">
              <h3>Sản phẩm</h3>
              <p><?php echo number_format($total_products) ?></p>
            </div>
          </div>

          <div class="card">
            <div class="card-icon"><i class="fas fa-newspaper"></i></div>
            <div class="card-info">
              <h3>Tin tức</h3>
              <p><?php echo number_format($total_news) ?></p>
            </div>
          </div>

          <div class="card">
            <div class="card-icon"><i class="fas fa-users"></i></div>
            <div class="card-info">
              <h3>Khách hàng</h3>
              <p><?php echo number_format($total_customers) ?></p>
            </div>
          </div>
        </div>
        <!-- ==================== THỐNG KÊ DOANH THU ==================== -->
        <h2 style="margin-top:30px;">📊 Thống kê doanh thu</h2>
        <div class="cards">
          <div class="card">
            <div class="card-icon"><i class="fas fa-calendar-day"></i></div>
            <div class="card-info">
              <h3>Hôm nay</h3>
              <p>Doanh thu: <strong><?php echo number_format($today['revenue_today'] ?? 0); ?> ₫</strong></p>
              <p>Khách mua: <?php echo number_format($today['customers_today'] ?? 0); ?></p>
            </div>
          </div>
          <div class="card">
            <div class="card-icon"><i class="fas fa-calendar-alt"></i></div>
            <div class="card-info">
              <h3>Tháng này</h3>
              <p>Doanh thu: <strong><?php echo number_format($month['revenue_month'] ?? 0); ?> ₫</strong></p>
              <p>Khách mua: <?php echo number_format($month['customers_month'] ?? 0); ?></p>
            </div>
          </div>
          <div class="card">
            <div class="card-icon"><i class="fas fa-calendar"></i></div>
            <div class="card-info">
              <h3>Năm nay</h3>
              <p>Doanh thu: <strong><?php echo number_format($year['revenue_year'] ?? 0); ?> ₫</strong></p>
              <p>Khách mua: <?php echo number_format($year['customers_year'] ?? 0); ?></p>
            </div>
          </div>
        </div>

        <!-- Biểu đồ doanh thu -->
        <div style="margin-top: 30px;">
          <h3>📈 Biểu đồ doanh thu theo tháng</h3>
          <canvas id="revenueChart" height="100"></canvas>
        </div>

        <!-- ==================== THỐNG KÊ ĐÁNH GIÁ ==================== -->
        <h2 style="margin-top:50px;">⭐ Thống kê đánh giá sản phẩm</h2>
        <div class="cards">
          <div class="card">
            <div class="card-icon"><i class="fas fa-star"></i></div>
            <div class="card-info">
              <h3>Tổng số đánh giá</h3>
              <p><?php echo number_format($total_reviews['total_reviews'] ?? 0); ?></p>
            </div>
          </div>
          <div class="card">
            <div class="card-icon"><i class="fas fa-star-half-alt"></i></div>
            <div class="card-info">
              <h3>Trung bình sao</h3>
              <p><?php echo ($avg_rating['avg_rating'] ?? 0); ?> / 5</p>
            </div>
          </div>
          <div class="card">
            <div class="card-icon"><i class="fas fa-box-open"></i></div>
            <div class="card-info">
              <h3>Sản phẩm được đánh giá nhiều nhất</h3>
              <p>
                <?php echo !empty($top_product['name']) 
                  ? htmlspecialchars($top_product['name']) . ' (' . $top_product['review_count'] . ' đánh giá)' 
                  : 'Chưa có dữ liệu'; ?>
              </p>
            </div>
          </div>
          <div class="card">
            <div class="card-icon"><i class="fas fa-user-edit"></i></div>
            <div class="card-info">
              <h3>Khách hàng đánh giá nhiều nhất</h3>
              <p>
                <?php echo !empty($top_customer['name']) 
                  ? htmlspecialchars($top_customer['name']) . ' (' . $top_customer['review_count'] . ' đánh giá)' 
                  : 'Chưa có dữ liệu'; ?>
              </p>
            </div>
          </div>
        </div>

        <!-- Biểu đồ phân bố sao -->
        <div style="margin-top: 30px;">
          <h3>📊 Biểu đồ phân bố số sao trong đánh giá</h3>
          <canvas id="ratingChart" height="100"></canvas>
        </div>
      </div>


      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('revenueChart');
    const chart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: <?php echo json_encode($months); ?>,
        datasets: [{
          label: 'Doanh thu (VNĐ)',
          data: <?php echo json_encode($revenues); ?>,
          borderColor: 'rgba(75, 192, 192, 1)',
          backgroundColor: 'rgba(75, 192, 192, 0.2)',
          fill: true,
          tension: 0.3
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return value.toLocaleString('vi-VN') + ' ₫';
              }
            }
          }
        }
      }
    });
  </script>
  <script>
  // Biểu đồ phân bố sao
    const ctxRating = document.getElementById('ratingChart');
    const ratingChart = new Chart(ctxRating, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($star_labels); ?>,
        datasets: [{
          label: 'Số lượng đánh giá',
          data: <?php echo json_encode($star_counts); ?>,
          backgroundColor: [
            '#FFD700', '#FFC107', '#FFB300', '#FFA000', '#FF8F00'
          ],
          borderRadius: 6
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            ticks: { precision:0 },
            title: { display: true, text: 'Số lượng đánh giá' }
          },
          x: {
            title: { display: true, text: 'Mức sao' }
          }
        },
        plugins: {
          legend: { display: false }
        }
      }
    });
  </script>
  <style>
      .card-icon i.fa-star,
      .card-icon i.fa-star-half-alt {
        color: #ffcc00;
      }
  </style>

  <script src="js/script.js"></script>
</body>
</html>
