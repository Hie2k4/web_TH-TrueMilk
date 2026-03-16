-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 23, 2025 lúc 02:44 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `web_cuoiki`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `status`, `created_at`) VALUES
(3, 'sữa tươi', 'danh mục bán các loại sữa tươi', 'active', '2025-04-23 15:58:00'),
(4, 'sữa hạt', 'danh mục bán các sản phẩm sữa hạt', 'active', '2025-04-23 15:58:16'),
(5, 'sữa chua/kem', 'danh mục bán sữa chua và kem', 'active', '2025-04-23 15:59:13'),
(20, 'Khác', 'Các sản phẩm khác', 'active', '2025-10-10 08:58:17');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `birthdate` date NOT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `gender`, `birthdate`, `address`, `status`, `created_at`, `username`, `password`) VALUES
(1, 'Ngô Tiến Lộc', 'sendongthap@gmail.com', '0123012', 'male', '2004-10-12', 'Gia Lâm - Hà Nội', 'active', '2025-04-23 18:45:01', 'user1', '123123'),
(2, 'Ngô Tiến Lộc', 'dasd1@gmail.com', '123123', 'male', '0000-00-00', 'Ngô Tiến Lộc', 'active', '2025-04-23 18:45:42', 'user2', '123456'),
(3, 'hieu', 'hieuvunguyen234@gmail.com', '', 'male', '0000-00-00', NULL, 'active', '2025-06-13 15:12:18', '1', '123456'),
(4, 'Nguyễn Văn B', 'nguyenvanb@example.com', '0905123456', 'male', '0000-00-00', '123 Đường Lê Lợi, Hà Nội', 'active', '2025-06-16 16:32:41', '', ''),
(7, 'a', 'taikhoanbikhoa@gmail.com', '0858512004', 'male', '0000-00-00', 'Phu tho', 'inactive', '2025-07-06 08:41:28', 'a', '1'),
(8, 'nguyễn vũ hiếu', '1@gmail.com', '', 'male', '0000-00-00', NULL, 'active', '2025-10-14 15:50:07', 'hiu05.04', '1'),
(9, 'nguyễn vũ hiếu', 'hieuvunguyen23@gmail.com', '', 'male', '0000-00-00', NULL, 'active', '2025-10-14 15:52:36', 'hieu2', '1'),
(10, 'nguyễn vũ hiếu', 'test@gmail.com', '', 'male', '0000-00-00', NULL, 'active', '2025-10-14 15:55:55', 'hiu0504', '1');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `image`, `status`, `created_at`, `updated_at`) VALUES
(13, 'TH true MILK HILO – KHÁC BIỆT VỀ CÔNG THỨC, GIẢI THÍCH BẰNG KỸ THUẬT, DINH DƯỠNG', '1.Vì sao sữa có lắng ở đáy hộp?\r\nCác sản phẩm sữa đã qua tiệt trùng có thể xuất hiện lắng đọng tự nhiên ở đáy hộp trong quá trình bảo quản. Mức độ lắng phụ thuộc vào điều kiện bảo quản, thành phần có trong sản phẩm, công nghệ sản xuất….\r\n\r\nTH true MILK HILO: sử dụng công nghệ enzyme thủy phân, có hàm lượng calci cao hơn 70% so với sữa tươi tiệt trùng nguyên chất. Calci tồn tại dưới dạng muối khoáng, khi bảo quản một thời gian, một phần khoáng này cùng với thành phần sữa xu hướng lắng xuống đáy hộp. Đây là hiện tượng hoàn toàn bình thường trong sản phẩm sữa thủy phân lactose, giàu khoáng chất calci từ sữa. Người tiêu dùng chỉ cần lắc đều trước khi uống để sữa trở lại trạng thái đồng nhất hơn giúp trải nghiệm vị ngon trọn vẹn và dinh dưỡng của sản phẩm.\r\n2. Vì sao màu sữa ngả vàng dần?\r\n\r\nCác sản phẩm sữa đã qua tiệt trùng có thể biến đổi màu theo thời gian do sự kết hợp giữa các thành phần dinh dưỡng trong sữa (đường khử và axit amin – Phản ứng Maillard là phản ứng tạo ra màu nâu phổ biến trong chế biến thực phẩm).\r\n\r\nỞ TH true MILK HILO, sự biến đổi màu này rõ rệt hơn: Màu sữa ban đầu trắng ngà, sau đó có thể chuyển sang vàng nhạt hoặc vàng nâu theo thời gian bảo quản. Tốc độ biến đổi phụ thuộc vào nhiều vào điều kiện bảo quản.  TH true MILK HILO có đặc tính này là do sản phẩm sử dụng công nghệ enzyme giúp phân giải đường sữa thành đường dễ hấp thu hơn, làm tăng lượng đường khử trong sản phẩm, do đó quan sát đổi màu rõ rệt hơn so với sữa thông thường.  Vì vậy, nhà sản xuất khuyến cáo sản phẩm cần được bảo quản nơi khô ráo, thoáng mát.\r\n\r\nĐây là hiện tượng biến đổi màu sinh hóa bình thường, không ảnh hưởng đến chất lượng hay độ an toàn của sản phẩm.\r\n\r\n3. Vì sao vị sữa khác với sữa tươi truyền thống?\r\n\r\nTH true MILK HILO có công thức ít béo hơn 60% so với sữa tươi tiệt trùng nguyên chất, không chứa lactose và giàu calci, do đó hương vị sẽ không giống sữa tươi nguyên chất thông thường.\r\n\r\nChính các đặc điểm trên giúp HILO phù hợp cho rộng rãi người tiêu dùng:\r\n\r\nNgười bất dung nạp lactose nhưng vẫn muốn uống sữa.\r\nNgười đang áp dụng chế độ ăn giảm chất béo.\r\nNgười có nhu cầu bổ sung calci cho cơ thể.\r\nTóm lại, các hiện tượng lắng, biến đổi màu hay khác biệt về hương vị của TH true MILK HILO không phải là hiện tượng bất thường của sản phẩm mà là các đặc tính tự nhiên, minh chứng cho công thức giàu calci, ít béo, không lactose. Khi hiểu rõ về mặt kỹ thuật, người tiêu dùng hoàn toàn có thể yên tâm sử dụng để bổ sung dinh dưỡng thật sự tốt sức khỏe.\r\n', '../uploads/news/68e5cd0161e65.png', 'active', '2025-10-08 02:30:45', '2025-10-08 02:31:29'),
(14, 'TẬP ĐOÀN TH RA MẮT SẢN PHẨM SỮA TƯƠI TIỆT TRÙNG HƯƠNG CHUỐI TỰ NHIÊN TH true MILK', 'Tự hào là nhà sản xuất sữa tươi sạch hàng đầu Việt Nam, TH đã nỗ lực không ngừng để mang đến cho người tiêu dùng bộ sản phẩm tốt cho sức khỏe, hoàn toàn từ thiên nhiên. Để đáp ứng nhu cầu ngày càng tăng của người tiêu dùng về các sản phẩm sữa tươi có hương vị thơm ngon đa dạng, TH đã nghiên cứu, phát triển và trân trọng giới thiệu sản phẩm mới: Sữa Tươi Tiệt Trùng Hương Chuối Tự Nhiên TH true MILK 180 ml.\r\nSản phẩm Sữa Tươi Tiệt Trùng Hương Chuối Tự Nhiên TH true MILK 180 ml được phát triển với các đặc điểm nổi bật như sau: \r\n\r\nSử dụng hoàn toàn sữa tươi trang trại, sạch, nguyên chất theo chuẩn của trang trại TH.\r\nSữa tươi kết hợp với hương chuối tự nhiên tạo nên sữa tươi tươi ngon, thơm ngậy.\r\nThành phần hoàn toàn từ thiên nhiên. Không sử dụng chất bảo quản, không sử dụng chất tạo màu tổng hợp, không sử dụng hương liệu tổng hợp.\r\nCung cấp các dưỡng chất thiết yếu như chất đạm, chất béo,… và các vitamin (A, B2,…), khoáng chất (calci, magnesi,…) có sẵn trong sữa tươi tốt cho sức khỏe.\r\nTH tin rằng sản phẩm Sữa Tươi Tiệt Trùng Hương Chuối Tự Nhiên TH true MILK 180 ml sẽ đem đến cho Quý Khách hàng thêm lựa chọn sản phẩm đa dạng, thơm ngon và tốt cho sức khỏe. TH rất mong sẽ tiếp tục nhận được sự hợp tác, ủng hộ của Quý Khách hàng. \r\n\r\nSản phẩm đã có bán tại các cửa hàng bán lẻ, siêu thị, cửa hàng TH true mart và kênh Thương Mại Điện Tử trên toàn quốc. ', '../uploads/news/68e5d039d3b08.png', 'active', '2025-10-08 02:45:13', '2025-10-08 02:45:13'),
(15, 'TH TRUE YOGURT KHẲNG ĐỊNH VỊ THẾ TẠI GIẢI THƯỞNG THƯƠNG HIỆU TOÀN CẦU 2025', 'Với ba giải thưởng quốc tế vừa được trao cho các sản phẩm sữa chua TH true YOGURT tại Global Brand Awards 2025, Tập đoàn TH đang viết tiếp hành trình đưa thực phẩm sạch Việt Nam vươn tầm thế giới.\r\n\r\nBa sản phẩm của TH được vinh danh tại Global Brand Awards 2025\r\n\r\nBa sản phẩm sữa chua TH true YOGURT của tập đoàn TH vừa được vinh danh tại Global Brand Awards 2025 (Giải thưởng Thương hiệu toàn cầu 2025)  khẳng định sản phẩm Việt hoàn toàn có thể sánh ngang với thế giới bằng chất lượng thật, giá trị thật và tinh thần phụng sự vì sức khỏe cộng đồng.\r\n\r\nĐây không chỉ sự ghi nhận cho chất lượng và sáng tạo, mà còn là dấu mốc cho một hành trình dài đầy kiên định – hành trình của một thương hiệu Việt đã dám nghĩ lớn, làm lớn.\r\n\r\nVươn tầm quốc tế với những sản phẩm đột phá\r\nGiành giải “Sản phẩm sữa tự nhiên xuất sắc nhất” (Best Natural Dairy Product) – sữa chua ăn TH true YOGURT gây ấn tượng bởi sự thuần khiết đến từ công thức chế biến hoàn toàn từ sữa tươi sạch nguyên chất của trang trại TH, được lên men tự nhiên, không chất bảo quản, không phụ gia tổng hợp.\r\n\r\nQuá trình lên men trực tiếp, sử dụng các chủng men chọn lọc giúp giảm thiểu tối đa sự nhiễm tạp từ bên ngoài và gìn giữ vẹn nguyên tinh túy thiên nhiên cùng các dưỡng chất. Đồng thời, các chủng men đã được chứng minh hiệu quả trong hỗ trợ tiêu hóa và tăng cường miễn dịch.\r\n\r\nÔng Phạm Thế Quyền, Giám đốc Nghiên cứu và Phát triển Tập đoàn TH cho biết sữa chua TH true YOGURT là một trong những sản phẩm chiến lược của TH, được đầu tư rất nhiều công sức và tâm huyết để tạo ra những sản phẩm không những thơm ngon, bổ dưỡng mà còn tốt cho tiêu hóa và tăng cường miễn dịch. Từ đó, góp phần nuôi dưỡng và xây dựng tầm vóc Việt lớn mạnh hơn.\r\n\r\n“Sau sữa tươi TH true MILK, với sữa chua TH true YOGURT, một lần nữa, chúng tôi tự hào là người tiên phong trong việc tạo ra các sản phẩm dinh dưỡng tự nhiên trên thị trường Việt Nam” – ông Quyền nói.\r\n\r\nÔng Arthur Solomon, cố vấn nghiên cứu và phân tích thị trường của Tạp chí Global Brands – đơn vị tổ chức giải thưởng Global Brand Awards – nhấn mạnh giải thưởng sản phẩm sữa tự nhiên xuất sắc nhất trao cho TH true YOGURT được đánh giá từ các yếu tố toàn diện – kết hợp giữa khoa học sức khỏe, sự tinh khiết trong sản phẩm và niềm tin từ người tiêu dùng – các yếu tố rõ ràng đã gây ấn tượng mạnh với hội đồng xét chọn.\r\n\r\nĐây là minh chứng cho thấy một thương hiệu đến từ Việt Nam hoàn toàn có thể cạnh tranh bằng cả sự đổi mới lẫn tính chính trực, ngay cả trong một hạng mục đầy cạnh tranh với sự góp mặt của nhiều tên tuổi toàn cầu.\r\n\r\nGiành giải “Sản phẩm xuất sắc trong đổi mới sáng tạo ngành sữa” (Excellence in Dairy Innovation) là TH true YOGURT TOP CUP, bộ sản phẩm sữa chua ăn cao cấp ra mắt giữa năm 2024 của TH, gồm sữa chua cốm nếp giòn từ nhiên và sữa chua ngũ cốc ca cao tự nhiên (hay còn gọi sữa chua TOP CUP).\r\n\r\nSản phẩm đại diện cho thế hệ sữa chua mới với thiết kế bao bì 2 ngăn sáng tạo, tách riêng phần topping (như cốm nếp giòn, ngũ cốc cacao) và phần sữa chua sánh mịn bên dưới. Cấu trúc này không chỉ giữ trọn độ giòn và hương thơm của topping, mà còn cho phép người dùng tùy biến cách thưởng thức theo sở thích, từ đó nâng tầm trải nghiệm ẩm thực.\r\n\r\nSự kết hợp giữa hương vị thơm ngon – tiện ích sử dụng – thiết kế hiện đại đã giúp TH true YOGURT TOP CUP chinh phục hội đồng quốc tế, trở thành hình mẫu cho sản phẩm sữa chua “chuẩn quốc tế” xuất phát từ Việt Nam.\r\n\r\nNắm bắt xu hướng “ăn lành – sống khỏe”, sản phẩm sữa uống lên men TH true YOGURT PROBIOTICS mang đến giải pháp tăng cường đề kháng và chăm sóc hệ tiêu hóa với hàm lượng lên đến 18 tỉ lợi khuẩn/chai 85ml.\r\n\r\nĐược lên men tự nhiên từ sữa tươi tách béo, kết hợp hai chủng lợi khuẩn khoa học: L.casei-01 và F-19, sản phẩm đã được nghiên cứu lâm sàng về khả năng cân bằng hệ vi sinh đường ruột, điều hòa miễn dịch và nâng cao sức khỏe tổng thể.\r\n\r\nKhông sử dụng chất bảo quản hay thành phần hóa tổng hợp, TH true YOGURT PROBIOTICS khẳng định bản sắc “thật sự thiên nhiên” và cam kết dài hạn của TH trong hành trình đồng hành cùng sức khỏe cộng đồng. Đây cũng là lý do sản phẩm được vinh danh với giải thưởng “Sản phẩm xuất sắc trong giải pháp tăng cường sức khỏe” (Excellence in Gut Health Solutions).\r\n\r\n\r\n\r\n', '../uploads/news/68e5d34798acc.jpg', 'active', '2025-10-08 02:58:15', '2025-10-08 02:58:15'),
(16, 'TẬP ĐOÀN TH KHÁNH THÀNH NHÀ MÁY CHẾ BIẾN SỮA CÔNG SUẤT HÀNG ĐẦU LIÊN BANG NGA', 'Ngày 11/5/2025 tại Liên bang Nga, Tập đoàn TH tổ chức lễ khánh thành Nhà máy chế biến sữa tươi sạch có công suất lớn hàng đầu nước Nga tại huyện Borovsk, tỉnh Kaluga. Buổi lễ có sự tham dự của Tổng Bí thư Tô Lâm cùng đoàn đại biểu cấp cao Việt Nam và Phó Thủ tướng Nga Dmitry Chernyshenko.\r\n\r\nDiễn ra cùng ngày với Diễn đàn Doanh nghiệp Việt Nam – Liên bang Nga tại Thủ đô Moscow – một trong những hoạt động của Tổng Bí thư Tô Lâm trong chuyến thăm chính thức đến Liên bang Nga theo lời mời của Tổng thống Vladimir Putin, lễ khánh thành tại Kaluga được truyền hình trực tiếp tới Diễn đàn như một biểu tượng về thành quả hợp tác giữa 2 nước.\r\n\r\n\r\nTại đây, các lãnh đạo cấp cao của Đảng, Nhà nước Việt Nam và Liên bang Nga đã nhấn nút khánh thành Nhà máy chế biến sữa tươi sạch TH, hoàn thiện mắt xích quan trọng trong chuỗi sản xuất khép kín “từ đồng cỏ xanh đến ly sữa sạch”, sản xuất các sản phẩm sữa tươi sạch mang thương hiệu TH true MILK. Nhà máy là minh chứng cho lời nói của Anh hùng Lao động Thái Hương – Nhà sáng lập Tập đoàn TH, “kiến trúc sư trưởng” của Dự án: “Tôi sẽ đưa ly sữa Việt Nam ra thế giới”.\r\nTrước khi Tập đoàn TH sang đầu tư tại Liên bang Nga, Việt Nam tập trung hợp tác đầu tư các ngành thế mạnh của Nga như dầu khí, nhưng giờ là một lĩnh vực rất khác – lĩnh vực nông nghiệp.\r\n\r\nCác dự án nông nghiệp mà Tập đoàn TH đang triển khai ở Nga là bằng chứng của thế hệ doanh nhân mới của Việt Nam trong lĩnh vực mới, thể hiện năng lực tổ chức triển khai dự án khoa học, chuyên nghiệp, bài bản và nghiêm túc.\r\n\r\nTheo bà Thái Hương, nông nghiệp là nền tảng của một quốc gia, là ngành gắn liền với sinh kế của hàng triệu người dân. Liên bang Nga có lợi thế to lớn về nông nghiệp, đủ điều kiện đảm bảo an ninh lương thực và an toàn thực phẩm. Đi trên lợi thế thực chất đó sẽ đem lại những giá trị không giới hạn mà thế giới đang mơ ước và hướng tới – đó là nền nông nghiệp sạch hữu cơ phục vụ cho đời sống con người.\r\nỨng dụng khoa học công nghệ, khoa học quản trị để tạo ra một nền sản xuất tiên tiến, hiện đại, Dự án sữa của TH đạt năng suất và chất lượng sữa đứng top đầu Liên bang Nga và thế giới. Lễ Khánh thành nhà máy cũng truyền đi thông điệp “Hãy làm ly sữa thắm tình hữu nghị Việt – Nga” – lời cam kết của TH trong việc mang lại giá trị bền vững, góp phần vun đắp mối quan hệ đối tác toàn diện giữa hai nước.\r\n\r\nNhà sáng lập TH cũng cho biết, trong suốt tiến trình thực hiện Dự án Tổ hợp chăn nuôi bò sữa và chế biến sữa tại Kaluga nói riêng và trên toàn Nga nói chung, TH luôn nhận được sự quan tâm và đánh giá cao từ lãnh đạo hai nước. Tổng thống Nga Vladimir Putin đã nhiều lần nhắc đến TH như một điểm sáng hợp tác kinh tế, đánh giá cao kế hoạch hành động và tầm nhìn của bà Thái Hương, gọi bà là “doanh nhân tài ba”. Trong chuyến thăm Việt Nam giữa năm 2024, ông tiếp tục nhấn mạnh Tập đoàn TH là doanh nghiệp điển hình, có cách nhìn nhận nhạy bén và thấu đáo, đã nắm bắt thành công những cơ hội đầu tư tại thị trường Nga.\r\nNhà máy chế biến sữa tươi sạch TH tại Kaluga được xây dựng trên diện tích gần 15 ha trong Khu công nghiệp thuộc vùng kinh tế đặc biệt “Kaluga”, tại huyện Borovsk, tỉnh Kaluga, cách Moscow khoảng 100km. Nhà máy có công suất 1.000 tấn/ngày, trong đó giai đoạn 1 là 500 tấn/ngày, thuộc tốp nhà máy có công suất chế biến hàng đầu Liên bang Nga.\r\n\r\nNhà máy sử dụng nguyên liệu chế biến hoàn toàn từ nguồn sữa tươi chất lượng hàng đầu của các trang trại công nghệ cao TH tại tỉnh Moscow và Kaluga. Nhờ nguồn gien bò sữa cao sản nhập khẩu từ Mỹ, công nghệ tiên tiến và khoa học quản trị hiện đại, đàn bò TH tại Nga cho năng suất sữa trung bình đạt 40-41 lít/con/ngày, nhiều con 60-90 lít/ngày, cá biệt có con đạt 104 lít/ngày. Chất lượng sữa cũng vượt trội với độ béo 4,0% và độ đạm 3,2% cao nhất nước Nga.\r\n\r\nTrước khi Nhà máy chế biến sữa tươi sạch TH tại Kaluga được khánh thành, sữa tươi nguyên liệu của TH được đánh giá “hạng Nhất” và được thu mua với giá tốt bởi các hãng sữa lớn tại Nga như Danone, PepsiCo…Hiện tổng đàn bò sữa TH tại Kaluga và Moscow đã tiệm cận 10.000 con.\r\n\r\nSản phẩm của Nhà máy chế biến sữa tươi sạch TH tại Kaluga rất đa dạng, từ các sản phẩm truyền thống của Nga như sữa tươi thanh trùng, tiệt trùng, Smetana, Yogurt, Kefir, Ryazhenka, bơ, phô mai, kem… đến các sản phẩm phi truyền thống nhưng theo xu hướng của thời đại là bảo vệ sức khỏe trước các đại dịch không lây (béo phì, tim mạch, tiểu đường), đáp ứng khẩu vị địa phương kết hợp với những sáng tạo đặc biệt của TH.\r\n\r\nSau giai đoạn 1, Tập đoàn TH sẽ tiếp tục triển khai giai đoạn 2 của nhà máy để đạt tổng công suất 1.000 tấn/ngày vào năm 2026. Đồng thời, Tập đoàn có kế hoạch khởi công xây dựng trang trại K2 tại Kaluga và tiếp tục các hoạt động chăn nuôi bò sữa và chế biến sữa tươi sạch tại vùng Primorye (Viễn Đông), Cộng hòa Bashkortostan.\r\n\r\nSản phẩm TH true MILK sản xuất tại Nga không chỉ phục vụ thị trường nội địa Nga quy mô gần 145 triệu dân mà còn hướng tới xuất khẩu sang các thị trường khu vực và quốc tế như khối BRICS và châu Á – Thái Bình Dương. Tập đoàn cũng đặt mục tiêu phát triển các sản phẩm hữu cơ theo tiêu chuẩn quốc tế tại Nga.', '../uploads/news/68e5d45e4edb9.jpeg', 'active', '2025-10-08 03:02:54', '2025-10-08 03:02:54'),
(17, 'TUYÊN BỐ GIẢI THÍCH ĐỦ ĐIỀU KIỆN VỀ TRẠNG THÁI TRUNG HÒA CARBON', 'Tuyên bố giải thích đủ điều kiện (QES) bao gồm tất cả các thông tin cần thiết về trạng thái trung hòa carbon của đối tượng được lựa chọn. Tất cả thông tin được cung cấp trong báo cáo này đã được bên thứ ba (Control Union) xem xét và được coi là chính xác.\r\n\r\nNếu có bất kỳ thông tin nào ảnh hưởng đến tính hợp lệ của các tuyên bố, thì tài liệu này sẽ được cập nhật tương ứng để phản ánh tình trạng hiện tại của Công ty cổ phần Sữa TH đối với trạng thái trung hòa carbon.\r\n\r\nTài liệu này được công khai trên trang web: https://www.thmilk.vn/\r\n\r\nDữ liệu cho giai đoạn đăng ký đầu tiên này đã được xác minh bởi bên thứ ba độc lập là Control Union xác nhận rằng Tuyên bố trung hòa khí carbon nêu trong QES này được báo cáo phù hợp theo yêu cầu của PAS 2060:2014.', '../uploads/news/68e5d48bba14b.jpg', 'active', '2025-10-08 03:03:39', '2025-10-08 03:03:39'),
(18, 'TẬP ĐOÀN TH RA MẮT SẢN PHẨM MỚI SỮA CHUA KEM NGẬY TỰ NHIÊN TH TRUE YOGURT CREAMY', 'Với tâm huyết mang tới cho người tiêu dùng Việt Nam những sản phẩm tươi – ngon – bổ dưỡng từ thiên nhiên, THFC trân trọng giới thiệu sản phẩm Sữa Chua Kem Ngậy Tự Nhiên TH true YOGURT Creamy 100g hoàn toàn mới. Sản phẩm thuộc dòng sữa chua cao cấp, mang đến vị ngon ngất ngây và trải nghiệm khác biệt, là món tráng miệng dinh dưỡng, lành mạnh cho cả gia đình. \r\n\r\n\r\n\r\nSữa Chua Kem Ngậy Tự Nhiên mới nâng cấp trải nghiệm thưởng thức với cấu trúc sánh mịn, ngậy thơm, cũng như cung cấp năng lượng, dinh dưỡng tốt cho sức khỏe. Đây là lời khẳng định cho vị trí tiên phong trong đổi mới sáng tạo của TH với sản phẩm sữa chua mới, khác biệt và tiện lợi dành cho người tiêu dùng.  \r\n\r\nSữa Chua Kem Ngậy Tự Nhiên TH true YOGURT Creamy 100 g hứa hẹn trở thành lựa chọn của đông đảo người tiêu dùng: \r\n\r\nSử dụng hoàn toàn từ sữa tươi trang trại \r\n\r\nSản phẩm sử dụng sữa hoàn toàn từ sữa tươi trang trại, sạch, nguyên chất theo chuẩn của trang trại TH, lên men tự nhiên trên dây chuyền khép kín với công nghệ hiện đại. \r\n\r\nHoàn toàn tự nhiên \r\n\r\nSữa Chua Kem Ngậy sử dụng các nguyên liệu có nguồn gốc từ tự nhiên: không sử dụng chất bảo quản, không chứa các thành phần hóa tổng hợp \r\n\r\n4 g đạm* – ~X2 năng lượng** \r\n\r\nMỗi hộp sữa chua 100 g chứa 4 g đạm và cung cấp tới 122,2 kcal, gấp đôi năng lượng so với Sữa Chua Vị Tự Nhiên TH true YOGURT. \r\n\r\nDinh dưỡng tự nhiên \r\n\r\nSản phẩm cung cấp các chất dinh dưỡng thiết yếu như chất đạm, chất béo, calci, các vitamin và khoáng chất khác có sẵn trong sữa tươi, tốt cho sức khỏe của cả gia đình \r\n\r\nTrải nghiệm thưởng thức mới lạ  \r\n\r\nSữa chua cao cấp với cấu trúc sánh mịn, dẻo quyện, với vị chua dịu, ngọt thanh, ngậy thơm tự nhiên. Sản phẩm mang đến vị ngon ngất ngây, trải nghiệm khác biệt, là lựa chọn cho món tráng miệng hoặc bữa xế của cả gia đình \r\n\r\nSản phẩm mới Sữa Chua Kem Ngậy Tự Nhiên TH true YOGURT Creamy 100 G mang lại cho người tiêu dùng thêm lựa chọn tốt cho sức khỏe, phù hợp xu hướng dinh dưỡng lành mạnh và vị ngon thật sự thiên nhiên. Qua đó, Tập đoàn TH tiếp tục khẳng định sứ mệnh không ngừng cải tiến sản phẩm mới góp phần chăm sóc sức khỏe người tiêu dùng Việt. \r\n\r\nSản phẩm đã có bán tại các cửa hàng bán lẻ, siêu thị, cửa hàng TH true mart và kênh Thương Mại Điện Tử trên toàn quốc. ', '../uploads/news/68e5d4b689689.jpg', 'active', '2025-10-08 03:04:22', '2025-10-08 03:04:22');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `gender` enum('male','female') NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `note` text DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','shipping','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `product_id`, `quantity`, `gender`, `fullname`, `phone`, `address`, `note`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(16, 9, 165, 3, 'male', 'nguyễn vũ hiếu', '0886796333', 'Cvbv', 'a', 117000.00, 'completed', '2025-10-14 16:07:58', '2025-10-14 16:54:21'),
(17, 9, 165, 2, 'male', 'nguyễn vũ hiếu', '0886796333', 'Cvbv', '', 78000.00, 'completed', '2025-10-14 16:46:32', '2025-10-14 16:54:16'),
(18, 9, 147, 2, 'male', 'nguyễn vũ hiếu', '0886796333', 'Cvbv', '', 82000.00, 'completed', '2025-10-14 16:46:32', '2025-10-14 16:54:12'),
(19, 9, 162, 1, 'female', 'nguyễn vũ hiếu', '0886796333', 'Cvbv', '', 15000.00, 'completed', '2025-10-14 16:56:26', '2025-10-14 17:04:18'),
(20, 3, 161, 1, 'male', 'hieu', '0886796333', 'Cvbv', '', 39000.00, 'completed', '2025-09-01 17:03:59', '2025-09-01 17:04:25'),
(34, 9, 147, 2, 'male', 'nguyễn vũ hiếu', '0886796333', 'Hà Nội', 'Đơn hàng T1-1', 82000.00, 'completed', '2025-01-15 04:00:00', '2025-01-15 04:00:00'),
(35, 3, 165, 4, 'male', 'hieu', '0912345678', 'Hồ Chí Minh', 'Giao nhanh', 156000.00, 'completed', '2025-01-28 08:30:00', '2025-01-28 08:30:00'),
(36, 9, 162, 1, 'male', 'nguyễn vũ hiếu', '0886796333', 'Đà Nẵng', 'Đơn hàng T2-1', 15000.00, 'completed', '2025-02-05 02:00:00', '2025-02-05 02:00:00'),
(37, 10, 147, 3, 'male', 'nguyễn vũ hiếu', '0901234567', 'Hải Phòng', 'Giao vào T7', 123000.00, 'completed', '2025-02-20 09:00:00', '2025-10-15 04:02:41'),
(38, 3, 161, 5, 'male', 'hieu', '0912345678', 'Hà Nội', 'Lưu ý: đổi địa chỉ', 195000.00, 'completed', '2025-03-10 07:00:00', '2025-10-15 04:02:48'),
(39, 9, 165, 1, 'male', 'nguyễn vũ hiếu', '0886796333', 'Cần Thơ', 'Đơn hàng T3-2', 39000.00, 'completed', '2025-03-25 03:10:00', '2025-10-15 04:02:53'),
(40, 10, 147, 2, 'male', 'nguyễn vũ hiếu', '0901234567', 'Hồ Chí Minh', 'Giao gấp', 82000.00, 'completed', '2025-04-01 01:45:00', '2025-04-01 01:45:00'),
(41, 3, 162, 3, 'male', 'hieu', '0912345678', 'Đà Nẵng', 'Đặt cho bé', 45000.00, 'completed', '2025-04-18 05:00:00', '2025-04-18 05:00:00'),
(42, 9, 165, 10, 'male', 'nguyễn vũ hiếu', '0886796333', 'Hà Nội', 'Mua sỉ', 390000.00, 'completed', '2025-05-05 10:30:00', '2025-05-05 10:30:00'),
(43, 10, 161, 1, 'male', 'nguyễn vũ hiếu', '0901234567', 'Hải Phòng', 'Đơn hàng T5-2', 39000.00, 'completed', '2025-05-22 02:30:00', '2025-10-15 04:03:04'),
(44, 3, 147, 1, 'male', 'hieu', '0912345678', 'Hà Nội', 'Thanh toán thẻ', 41000.00, 'completed', '2025-06-02 03:40:00', '2025-06-02 03:40:00'),
(45, 9, 162, 2, 'male', 'nguyễn vũ hiếu', '0886796333', 'Hồ Chí Minh', 'Đơn hàng T6-2', 30000.00, 'completed', '2025-06-15 07:20:00', '2025-06-15 07:20:00'),
(46, 10, 165, 3, 'male', 'nguyễn vũ hiếu', '0901234567', 'Đà Nẵng', 'Khách mới', 117000.00, 'completed', '2025-06-28 04:15:00', '2025-10-15 04:02:34'),
(47, 3, 161, 2, 'male', 'hieu', '0912345678', 'Hải Phòng', 'Giao ngày mai', 78000.00, 'completed', '2025-07-05 08:50:00', '2025-07-05 08:50:00'),
(48, 9, 147, 4, 'male', 'nguyễn vũ hiếu', '0886796333', 'Hà Nội', 'Lưu ý giờ giao', 164000.00, 'completed', '2025-07-15 06:00:00', '2025-07-15 06:00:00'),
(49, 10, 162, 1, 'male', 'nguyễn vũ hiếu', '0901234567', 'Hồ Chí Minh', 'Đơn hàng T7-3', 15000.00, 'completed', '2025-07-29 11:00:00', '2025-07-29 11:00:00'),
(50, 3, 165, 5, 'male', 'hieu', '0912345678', 'Đà Nẵng', 'Sử dụng voucher', 195000.00, 'completed', '2025-08-01 02:00:00', '2025-08-01 02:00:00'),
(51, 9, 161, 2, 'male', 'nguyễn vũ hiếu', '0886796333', 'Hà Nội', 'Đơn hàng T8-2', 78000.00, 'completed', '2025-08-14 04:45:00', '2025-08-14 04:45:00'),
(52, 10, 147, 1, 'male', 'nguyễn vũ hiếu', '0901234567', 'Hải Phòng', 'Giao vào cuối tuần', 41000.00, 'completed', '2025-08-27 09:30:00', '2025-10-15 04:03:10'),
(53, 3, 162, 3, 'male', 'hieu', '0912345678', 'Hà Nội', 'Đơn hàng T9-1', 45000.00, 'completed', '2025-09-05 03:00:00', '2025-09-05 03:00:00'),
(54, 9, 165, 4, 'male', 'nguyễn vũ hiếu', '0886796333', 'Hồ Chí Minh', 'Đơn hàng T9-2', 156000.00, 'completed', '2025-09-18 07:00:00', '2025-09-18 07:00:00'),
(55, 10, 161, 1, 'male', 'nguyễn vũ hiếu', '0901234567', 'Đà Nẵng', 'Khách VIP', 39000.00, 'completed', '2025-09-30 10:00:00', '2025-10-15 04:02:28'),
(56, 3, 155, 1, 'male', 'nguyễn vũ hiếu', '0886796333', 'Cvbv', 'aa', 48000.00, 'completed', '2025-10-15 08:01:46', '2025-10-15 08:02:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `category_id`, `price`, `quantity`, `description`, `image`, `status`, `created_at`) VALUES
(147, 'Sữa Tươi Tiệt Trùng Nguyên Chất TH true MILK 1 L', 3, 41000.00, 100, 'Quy cách đóng gói: hộp giấy\r\nDung tích: 1 lít\r\n\r\n– Hoàn toàn từ sữa tươi sạch nguyên chất theo chuẩn của Trang trại TH\r\n– Được sản xuất theo một quy trình sạch, khép kín từ đồng cỏ đến bàn ăn\r\n– Không sử dụng chất bảo quản\r\n\r\n \r\n\r\nHướng dẫn bảo quản và sử dụng:\r\nBảo quản nơi khô ráo và thoáng mát.\r\nSau khi mở hộp, bảo quản lạnh ở 4°C- 10°C và sử dụng hết trong vòng 3 ngày.\r\nNgon hơn khi uống lạnh.\r\nSản phẩm có chứa sữa.\r\nHSD: 240 ngày kể từ ngày sản xuất\r\n\r\n \r\n\r\nThành phần dinh dưỡng trung trình trong 100 ml:\r\nNăng lượng:	60,1 kcal\r\nChất béo:	3,3 g\r\nChất đạm:	3,0 g\r\nCarbohydrat	4,6 g\r\nCanxi:	104 mg\r\nCác vitamin và khoáng chất có sẵn trong sữa tươi', '../uploads/products/68e5d6fde4e7b.jpg', 'active', '2025-10-08 03:14:05'),
(148, 'Sữa Tươi Tiệt Trùng Nguyên Chất TH true MILK 180 ml', 3, 39000.00, 100, 'Quy cách đóng gói: lốc 4 hộp\r\nDung tích: 180 ml/hộp\r\n– Hoàn toàn từ sữa tươi sạch nguyên chất theo chuẩn của Trang trại TH\r\n– Được sản xuất theo một quy trình sạch, khép kín từ đồng cỏ đến bàn ăn\r\n– Không sử dụng chất bảo quản\r\n\r\n \r\n\r\nHướng dẫn bảo quản và sử dụng:\r\nBảo quản nơi khô ráo và thoáng mát.\r\nSử dụng ngay sau khi mở.\r\nNgon hơn khi uống lạnh.\r\nSản phẩm có chứa sữa.\r\nHSD: 240 ngày kể từ ngày sản xuất\r\n\r\n \r\n\r\nThành phần dinh dưỡng trong 100ml\r\nNăng lượng:	60,1 kcal\r\nChất béo:	3,3 g\r\nChất đạm:	3,0 g\r\nCarbohydrat	4,6 g\r\nCanxi:	104 mg\r\nCác vitamin và khoáng chất có sẵn trong sữa tươi', '../uploads/products/68e5d8a366789.png', 'active', '2025-10-08 03:21:07'),
(149, ' Sữa Tươi Tiệt Trùng TH true MILK Hương Dâu Tự Nhiên 180 ml', 3, 39000.00, 100, '– Hoàn toàn từ sữa tươi trang trại, sạch, nguyên chất theo chuẩn của Trang trại TH\r\n– Được sản xuất theo một quy trình sạch, khép kín từ đồng cỏ đến bàn ăn\r\n– Không sử dụng chất bảo quản\r\n\r\n \r\n\r\nHướng dẫn bảo quản và sử dụng:\r\nBảo quản nơi khô ráo và thoáng mát.\r\nSử dụng ngay sau khi mở.\r\nNgon hơn khi uống lạnh.\r\nSản phẩm có chứa sữa.\r\nHSD: 240 ngày kể từ ngày sản xuất\r\n\r\n \r\n\r\nThành phần dinh dưỡng trung trình trong 100 ml:\r\nNăng lượng:	80 kcal\r\nChất béo:	3,2 g\r\nChất đạm:	2,8 g\r\nCarbohydrat	10 g\r\nCanxi:	107 mg\r\nCác vitamin và khoáng chất có sẵn trong sữa tươi', '../uploads/products/68e5d96f62c86.png', 'active', '2025-10-08 03:24:31'),
(150, 'Sữa Tươi Tiệt Trùng TH true MILK Sô Cô La Nguyên Chất 180 ml', 3, 39000.00, 100, '– Hoàn toàn từ sữa tươi trang trại, sạch, nguyên chất theo chuẩn của Trang trại TH\r\n– Được sản xuất theo một quy trình sạch, khép kín từ đồng cỏ đến bàn ăn\r\n– Không sử dụng chất bảo quản\r\n\r\nHướng dẫn bảo quản và sử dụng:\r\nBảo quản nơi khô ráo và thoáng mát.\r\nSử dụng ngay sau khi mở.\r\nNgon hơn khi uống lạnh.\r\nSản phẩm có chứa sữa.\r\nHSD: 240 ngày kể từ ngày sản xuất\r\n\r\n \r\n\r\nThành phần dinh dưỡng trung trình trong 100 ml:\r\nNăng lượng:	83,5 kcal\r\nChất béo:	3,5 g\r\nChất đạm:	3 g\r\nCarbohydrat	10 g\r\nCanxi:	100 mg\r\nCác vitamin và khoáng chất có sẵn trong sữa tươi', '../uploads/products/68e5d99ad730f.png', 'active', '2025-10-08 03:25:14'),
(151, 'TH true NUT Sữa hạt óc chó 180ml', 4, 16000.00, 250, 'Sữa hạt óc chó thơm béo, giàu Omega-3 giúp tăng cường trí não.', '../uploads/products/68e89e10b40e9.jpg', 'active', '2025-10-08 03:30:21'),
(152, 'TH true NUT Sữa hạt hạnh nhân 180ml', 4, 16000.00, 240, 'Sữa hạt hạnh nhân vị dịu nhẹ, cung cấp canxi và vitamin E tự nhiên.', '../uploads/products/68e89de0094c7.png', 'active', '2025-10-08 03:30:21'),
(153, 'TH true NUT Sữa hạt mắc ca 180ml', 4, 17000.00, 230, 'Sữa hạt mắc ca cao cấp, chứa chất béo tốt và protein thực vật.', '../uploads/products/68e89d8659521.png', 'active', '2025-10-08 03:30:21'),
(154, 'TH true NUT Sữa hạt và gấc 180ml', 4, 15000.00, 260, 'Sữa hạt và gấc thanh mát, giúp an thần và hỗ trợ giấc ngủ.', '../uploads/products/68e89d69e8ff3.jpeg', 'active', '2025-10-08 03:30:21'),
(155, 'TH true NUT Sữa hạt kết hợp óc chó & mắc ca 1L', 4, 48000.00, 120, 'Sự kết hợp hoàn hảo giữa hai loại hạt giàu dinh dưỡng – óc chó và mắc ca.', '../uploads/products/68e89d21abd00.jpg', 'active', '2025-10-08 03:30:21'),
(156, 'TH true YOGURT Sữa chua tự nhiên 100g', 5, 10000.00, 300, 'Sữa chua tự nhiên lên men chuẩn, vị chua dịu nhẹ tốt cho tiêu hóa.', '../uploads/products/68e89ec4dc806.jpg', 'active', '2025-10-08 03:30:40'),
(157, 'TH true YOGURT Sữa chua hương dâu 100g', 5, 11000.00, 280, 'Sữa chua hương dâu tự nhiên, thơm ngon, bổ sung lợi khuẩn.', '../uploads/products/68e89eaadbb49.webp', 'active', '2025-10-08 03:30:40'),
(158, 'TH true YOGURT Sữa chua uống việt quất 180ml', 5, 13000.00, 260, 'Sữa chua uống hương việt quất, giúp tăng cường hệ miễn dịch.', '../uploads/products/68e89e927fc1a.jpg', 'active', '2025-10-08 03:30:40'),
(159, 'TH true ICE CREAM Kem sữa tươi vị vani 80ml', 5, 15000.00, 200, 'Kem sữa tươi vị vani tinh tế, mát lạnh và béo ngậy tự nhiên.', '../uploads/products/68e89e79e99a3.png', 'active', '2025-10-08 03:30:40'),
(160, 'TH true ICE CREAM Kem hương xoài 80ml', 5, 15000.00, 200, 'Kem hương xoài tự nhiên, vị ngọt thanh, giải nhiệt cho mùa hè.', '../uploads/products/68e89e5acdca1.png', 'active', '2025-10-08 03:30:40'),
(161, 'Sữa Tươi Tiệt Trùng TH true MILK Sô Cô La Nguyên Chất 180 ml', 3, 39000.00, 100, '– Hoàn toàn từ sữa tươi trang trại, sạch, nguyên chất theo chuẩn của Trang trại TH\r\n– Được sản xuất theo một quy trình sạch, khép kín từ đồng cỏ đến bàn ăn\r\n– Không sử dụng chất bảo quản\r\n\r\nHướng dẫn bảo quản và sử dụng:\r\nBảo quản nơi khô ráo và thoáng mát.\r\nSử dụng ngay sau khi mở.\r\nNgon hơn khi uống lạnh.\r\nSản phẩm có chứa sữa.\r\nHSD: 240 ngày kể từ ngày sản xuất\r\n\r\n \r\n\r\nThành phần dinh dưỡng trung trình trong 100 ml:\r\nNăng lượng:	83,5 kcal\r\nChất béo:	3,5 g\r\nChất đạm:	3 g\r\nCarbohydrat	10 g\r\nCanxi:	100 mg\r\nCác vitamin và khoáng chất có sẵn trong sữa tươi', '../uploads/products/68e5dae927f60.png', 'active', '2025-10-08 03:30:49'),
(162, 'TH true NUT Sữa hạt gạo lứt 180ml', 4, 15000.00, 260, 'Sữa hạt gạo lứt thơm nhẹ, giàu chất xơ, hỗ trợ tiêu hóa và kiểm soát cân nặng.', '../uploads/products/68e89cad0805c.jpg', 'active', '2025-10-08 03:32:23'),
(163, 'TH true NUT Sữa hạt đậu nành không đường 1L', 4, 35000.00, 240, 'Sữa đậu nành nguyên chất không đường, tốt cho sức khỏe tim mạch.', '../uploads/products/68e89ca5a8783.jpg', 'active', '2025-10-08 03:32:23'),
(164, 'TH true YOGURT Sữa chua uống hương cam 180ml', 5, 13000.00, 200, 'Sữa chua uống hương cam tự nhiên, cung cấp vitamin C giúp tăng cường sức đề kháng.', '../uploads/products/68e89e3b9ff35.jpg', 'active', '2025-10-08 03:32:23'),
(165, 'Sữa Tươi Tiệt Trùng TH true MILK Sô Cô La Nguyên Chất 180 ml', 3, 39000.00, 100, '– Hoàn toàn từ sữa tươi trang trại, sạch, nguyên chất theo chuẩn của Trang trại TH\r\n– Được sản xuất theo một quy trình sạch, khép kín từ đồng cỏ đến bàn ăn\r\n– Không sử dụng chất bảo quản\r\n\r\nHướng dẫn bảo quản và sử dụng:\r\nBảo quản nơi khô ráo và thoáng mát.\r\nSử dụng ngay sau khi mở.\r\nNgon hơn khi uống lạnh.\r\nSản phẩm có chứa sữa.\r\nHSD: 240 ngày kể từ ngày sản xuất\r\n\r\n \r\n\r\nThành phần dinh dưỡng trung trình trong 100 ml:\r\nNăng lượng:	83,5 kcal\r\nChất béo:	3,5 g\r\nChất đạm:	3 g\r\nCarbohydrat	10 g\r\nCanxi:	100 mg\r\nCác vitamin và khoáng chất có sẵn trong sữa tươi', '../uploads/products/68e5db4ec0c14.png', 'active', '2025-10-08 03:32:30'),
(186, 'Nước Ép Trái Cây Thơm Dứa (Lốc 6 hộp)', 20, 75000.00, 150, 'Nước ép 100% tự nhiên, không thêm đường.', NULL, 'active', '2025-10-10 08:59:21'),
(187, 'Thực phẩm bổ sung Sữa Non 100 viên', 20, 450000.00, 70, 'Hỗ trợ tăng cường hệ miễn dịch và sức đề kháng.', NULL, 'active', '2025-10-10 08:59:21'),
(188, 'Nước Uống Collagen & Lô Hội (Chai 300ml)', 20, 42000.00, 190, 'Thức uống làm đẹp da, bổ sung collagen và nha đam.', NULL, 'active', '2025-10-10 08:59:21'),
(189, 'Bánh Yogurt Ăn Kiêng (Hộp 10 gói)', 20, 55000.00, 130, 'Bánh làm từ yogurt sấy khô, ít calo, thích hợp cho ăn vặt.', NULL, 'active', '2025-10-10 08:59:21'),
(190, 'Thức Uống Lúa Mạch Vị Socola 200ml (Lốc 8)', 20, 99000.00, 220, 'Thức uống lúa mạch bổ sung vi chất cho trẻ em.', NULL, 'active', '2025-10-10 08:59:21'),
(191, 'Trà Atiso Đỏ Hộp 20 Túi Lọc', 20, 65000.00, 90, 'Trà thảo mộc giúp thanh nhiệt, giải độc gan.', NULL, 'active', '2025-10-10 08:59:21'),
(192, 'Bột Sữa Dừa Tươi Nguyên Chất 500g', 20, 89000.00, 105, 'Bột sữa dừa tiện lợi, dùng để nấu chè hoặc pha chế.', NULL, 'active', '2025-10-10 08:59:21'),
(193, 'Nước Điện Giải Isotonic Vị Cam', 20, 28000.00, 170, 'Bù nước và khoáng chất nhanh chóng sau khi tập luyện.', NULL, 'active', '2025-10-10 08:59:21'),
(194, 'Bột Ăn Dặm Pha Sữa Vị Chuối Yến Mạch', 20, 135000.00, 60, 'Sản phẩm dinh dưỡng cho trẻ từ 6 tháng tuổi.', NULL, 'active', '2025-10-10 08:59:21'),
(195, 'Nước Ép Cần Tây Hữu Cơ Ép Lạnh 250ml', 20, 49000.00, 140, 'Nước ép cần tây tươi, làm sạch cơ thể, hữu cơ 100%.', NULL, 'active', '2025-10-10 08:59:21');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `rating` tinyint(1) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `product_id`, `customer_id`, `rating`, `comment`, `admin_reply`, `created_at`, `updated_at`) VALUES
(1, 165, 3, 5, 'aaaa', NULL, '2025-10-14 15:42:59', '2025-10-14 15:43:34'),
(2, 165, 9, 5, 'ádashdjashdakjs', '', '2025-10-14 15:56:42', '2025-10-15 03:34:31'),
(3, 155, 9, 4, 'ádasdas', '', '2025-10-14 16:15:24', '2025-10-14 17:02:15'),
(6, 161, 3, 1, '1', NULL, '2025-10-15 03:46:06', '2025-10-15 03:46:06'),
(7, 150, 3, 2, '1', '????', '2025-10-15 03:46:22', '2025-10-15 07:45:40'),
(9, 147, 9, 5, 'Sữa tươi ngon, đóng gói cẩn thận. Rất hài lòng.', NULL, '2025-01-18 03:00:00', '2025-10-15 03:57:43'),
(10, 165, 3, 5, 'Vị sô cô la đậm đà, bé rất thích. Sẽ mua lại.', NULL, '2025-01-30 07:00:00', '2025-10-15 03:57:43'),
(11, 162, 9, 4, 'Sữa hạt gạo lứt uống nhẹ bụng, tốt cho sức khỏe.', NULL, '2025-02-10 04:30:00', '2025-10-15 03:57:43'),
(12, 147, 10, 5, 'Giá tốt, chất lượng sữa luôn đảm bảo. Giao hàng nhanh.', NULL, '2025-02-25 03:45:00', '2025-10-15 03:57:43'),
(13, 161, 3, 4, 'Hộp 180ml tiện lợi mang đi làm. Hơi ít mẫu mã.', NULL, '2025-03-15 08:00:00', '2025-10-15 03:57:43'),
(14, 165, 9, 5, 'Mùi vị tuyệt vời, không quá ngọt. Đã giới thiệu cho bạn bè.', NULL, '2025-03-28 02:30:00', '2025-10-15 03:57:43'),
(15, 147, 10, 5, 'Đã mua loại 1L nhiều lần. Vẫn rất chất lượng.', NULL, '2025-04-05 10:00:00', '2025-10-15 03:57:43'),
(16, 162, 3, 4, 'Sữa hạt uống ổn, mong có thêm vị mới lạ hơn.', NULL, '2025-04-20 05:30:00', '2025-10-15 03:57:43'),
(17, 165, 9, 5, 'Mua số lượng lớn để dùng dần. Chất lượng không đổi. Giao hàng cẩn thận.', NULL, '2025-05-10 09:00:00', '2025-10-15 03:57:43'),
(18, 161, 10, 3, 'Sản phẩm giao hơi chậm so với lần trước. Chất lượng sữa vẫn tốt.', NULL, '2025-05-25 07:30:00', '2025-10-15 03:57:43'),
(19, 147, 3, 5, 'Giao hàng đúng hẹn, sản phẩm mới. 5 sao.', NULL, '2025-06-05 02:15:00', '2025-10-15 03:57:43'),
(20, 162, 9, 4, 'Sữa hạt ngon, nhưng lần này hộp bị móp nhẹ.', NULL, '2025-06-20 03:00:00', '2025-10-15 03:57:43'),
(21, 165, 9, 5, 'Mua lại thường xuyên, rất tin tưởng chất lượng sản phẩm của TH.', NULL, '2025-07-20 09:30:00', '2025-10-15 03:57:43'),
(22, 161, 3, 5, 'Rất ngon! Là lựa chọn yêu thích của gia đình.', NULL, '2025-08-16 05:00:00', '2025-10-15 03:57:43'),
(23, 147, 10, 4, 'Chất lượng tốt, nhưng giá hơi cao so với thị trường.', NULL, '2025-09-02 04:00:00', '2025-10-15 03:57:43'),
(24, 158, 3, 5, 'ngon', NULL, '2025-10-15 07:34:21', '2025-10-15 07:34:21'),
(25, 159, 3, 4, 'ngon', NULL, '2025-10-15 07:44:22', '2025-10-15 07:44:22'),
(26, 164, 3, 4, 'a', 'a', '2025-10-15 07:47:37', '2025-10-15 07:47:50');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `tax_code` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `name`, `contact_person`, `phone`, `email`, `address`, `tax_code`, `status`, `created_at`) VALUES
(1, 'Công ty TNHH Thức ăn Chăn nuôi Hợp Phát', 'Ông Phan Văn Nam', '024-37890123', 'hpfeed@hophat.vn', 'Lô A1, Khu Công nghiệp Sài Đồng B, Long Biên, Hà Nội', '0100789012', 'active', '2025-10-14 22:42:46'),
(2, 'Công ty Cổ phần Bao bì & Vật liệu Đóng gói Việt Nam', 'Bà Lê Thị Thu', '028-36789000', 'lethu@vietpack.com', '105 Đường Bến Vân Đồn, Quận 4, TP.HCM', '0300456789', 'active', '2025-10-14 22:42:46'),
(3, 'Công ty TNHH Vận tải & Kho lạnh Bắc Nam', 'Ông Nguyễn Hữu An', '0903112233', 'huuan@coldlogistics.vn', 'Kho Bãi Số 5, Cảng Cát Lái, Quận 2, TP.HCM', '0305009988', 'active', '2025-10-14 22:42:46'),
(4, 'Công ty Cổ phần Giải pháp Nông nghiệp Số AgriTech', 'Chị Hoàng Mai Ly', '027-45678901', 'ly.hm@agritech.com.vn', 'Tầng 5, Tòa nhà Innovation, Khu Công nghệ Cao, TP. Thủ Đức', '0309005544', 'active', '2025-10-14 22:42:46'),
(5, 'Trung tâm Kiểm định và Chứng nhận Hàng hóa Quốc tế', 'Dr. David Chung', '0987654321', 'qc_dept@globalcert.org', '300 Đường Pasteur, Quận 3, TP.HCM', '0300101010', 'inactive', '2025-10-14 22:42:46');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Chỉ mục cho bảng `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Chỉ mục cho bảng `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=196;

--
-- AUTO_INCREMENT cho bảng `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Các ràng buộc cho bảng `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
