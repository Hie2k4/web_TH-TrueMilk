<?php
session_start();
require_once 'config/config.php';

// Truy vấn lấy tất cả tin tức
$sql = "SELECT * FROM news ORDER BY id DESC" ;
$news = mysqli_query($conn, $sql);

$page_title = "Sản phẩm macbook";
include 'web/components/head.php';
?>
<body>
    <?php include 'web/components/header.php'; ?>

    <div class="tintuc">
        <a href="news.php">
            <h2>Newsfeed</h2>
        </a>

        <div class="newsfeed">
            <?php foreach ($news as $new): ?>
            <div class="new">
                <a href="news.php?id=<?php echo htmlspecialchars($new['id']); ?>">
                    <div class="img_news">
                        <img src="<?php echo htmlspecialchars(str_replace('../', '', $new['image'])); ?>" width="385px" height="176px" alt="<?php echo htmlspecialchars($new['title']); ?>" />
                    </div>
                    <div class="title_new">
                        <h5 class="newsfeed-title"><?php echo htmlspecialchars($new['title']); ?></h5> 
                        <div class="date_new">
                            <p style="font-size: 12px; display: flex; justify-content: flex-end; margin-top: 8px"><?php echo htmlspecialchars($new['created_at']); ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>        
        </div>
    </div>
    <?php include 'web/components/footer.php';?>

    <style>
        /* === BỔ SUNG: CSS ĐỂ TẠO FORM ĐỒNG ĐỀU (CÙNG 1 FORM) === */
        
        /* 1. Đặt chiều cao cố định cho thẻ bài viết */
        .new {
            /* Giả định chiều cao card mong muốn, điều chỉnh nếu cần */
            height: 280px; 
            overflow: hidden; /* Quan trọng: ẩn nội dung thừa nếu có */
            /* Thêm box-shadow/border để card rõ ràng hơn */
            border: 1px solid #eee;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        /* 2. Áp dụng Ellipsis cho tiêu đề (buộc 1 dòng) */
        .newsfeed-title {
            white-space: nowrap;      /* Ngăn văn bản xuống dòng */
            overflow: hidden;         /* Ẩn phần văn bản tràn ra */
            text-overflow: ellipsis;  /* Hiển thị dấu ba chấm */
            display: block; 
            margin-top: 10px;
            font-size: 16px;
            font-weight: 500;
        }

        /* 3. Đảm bảo bố cục lưới Newsfeed hoạt động chính xác */
        .newsfeed {
            display: grid;
            /* Ví dụ: 3 cột đều nhau, điều chỉnh nếu bạn dùng layout khác */
            grid-template-columns: repeat(3, 1fr); 
            gap: 20px;
            padding: 20px 0;
            max-width: 1200px; /* Điều chỉnh kích thước container chính */
            margin: 0 auto;
        }

        /* 4. Đảm bảo hình ảnh vừa vặn */
        .img_news img {
            width: 100%;
            height: 100%; /* Đảm bảo hình ảnh lấp đầy .img_news */
            object-fit: cover; /* Cắt ảnh nếu cần để vừa khung */
            border-radius: 8px 8px 0 0;
        }
        
        .img_news {
            /* Đặt chiều cao cố định cho khung ảnh (ví dụ: 60% chiều cao card) */
            height: 180px; 
            overflow: hidden;
        }
    </style>
</body>
</html>