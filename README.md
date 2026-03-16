# 🥛 Web TH True Milk

Website bán hàng **TH True Milk** được xây dựng bằng **PHP, MySQL, HTML, CSS và JavaScript**.
Project mô phỏng hệ thống bán hàng online với chức năng quản lý sản phẩm, giỏ hàng và đặt hàng.

---

## 📌 Giới thiệu

Website cho phép người dùng:

* Xem danh sách sản phẩm
* Xem chi tiết sản phẩm
* Đăng ký / đăng nhập tài khoản
* Thêm sản phẩm vào giỏ hàng
* Đặt hàng
* Xem tin tức

Ngoài ra hệ thống có **trang quản trị (Admin)** để quản lý sản phẩm và dữ liệu.

---

## 🛠 Công nghệ sử dụng

* **Frontend**

  * HTML
  * CSS
  * JavaScript

* **Backend**

  * PHP

* **Database**

  * MySQL

* **Server**

  * XAMPP / Apache

---

## 📂 Cấu trúc thư mục

```
WEB_CUOKI
│
├── admin/          # Trang quản trị
├── config/         # Kết nối database
├── js/             # File JavaScript
├── style/          # CSS
├── uploads/        # Ảnh sản phẩm
├── web/            # Chức năng người dùng
│
├── index.php       # Trang chủ
├── signin.php      # Đăng nhập
├── signup.php      # Đăng ký
├── search.php      # Tìm kiếm sản phẩm
├── database.sql    # File tạo database
```

---

## ⚙️ Cài đặt và chạy project

### 1️⃣ Clone project

```bash
git clone https://github.com/Hie2k4/web_TH-TrueMilk.git
```

---

### 2️⃣ Copy project vào XAMPP

Copy thư mục project vào:

```
xampp/htdocs/
```

---

### 3️⃣ Import database

1. Mở **phpMyAdmin**
2. Tạo database mới:

```
web_cuoki
```

3. Import file:

```
web_cuoki.sql
```

---

### 4️⃣ Chạy website

Mở trình duyệt:

```
http://localhost/web_cuoki
```

---

## 👨‍💻 Chức năng chính

### Người dùng

* Đăng ký / đăng nhập
* Xem sản phẩm
* Xem chi tiết sản phẩm
* Thêm vào giỏ hàng
* Đặt hàng
* Xem tin tức

### Quản trị viên (Admin)

* Quản lý sản phẩm
* Quản lý danh mục
* Quản lý đơn hàng
* Quản lý người dùng

---


