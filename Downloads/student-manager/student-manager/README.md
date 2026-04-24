# Student Manager Plugin

## Thông tin sinh viên
- Họ tên: Nguyễn Thành Vinh
- MSSV: 23810310107

## Mô tả
Student Manager là plugin WordPress dùng để quản lý danh sách sinh viên. Plugin hỗ trợ tạo Custom Post Type "Sinh viên", nhập thông tin sinh viên bằng Meta Box và hiển thị danh sách sinh viên ngoài frontend bằng shortcode.

## Chức năng Backend
- Đăng ký Custom Post Type: **Sinh viên**.
- Hỗ trợ trường mặc định:
  - Title: Họ tên sinh viên.
  - Editor: Tiểu sử/Ghi chú.
- Tạo Custom Meta Box gồm:
  - MSSV.
  - Lớp/Chuyên ngành.
  - Ngày sinh.
- Lưu dữ liệu an toàn:
  - Sử dụng Nonce.
  - Kiểm tra quyền chỉnh sửa.
  - Sanitize dữ liệu trước khi lưu.

## Chức năng Frontend
Sử dụng shortcode sau trong Page/Post:

```text
[danh_sach_sinh_vien]
```

Shortcode sẽ hiển thị bảng gồm các cột:

| STT | MSSV | Họ tên | Lớp | Ngày sinh |
|---|---|---|---|---|

## Cấu trúc thư mục
```text
student-manager/
├── student-manager.php
├── includes/
│   ├── cpt-student.php
│   ├── meta-boxes.php
│   └── shortcode.php
├── assets/
│   └── style.css
└── README.md
```

## Cách cài đặt
1. Nén thư mục `student-manager` thành file `student-manager.zip`.
2. Vào WordPress Admin.
3. Chọn **Plugins → Add New Plugin → Upload Plugin**.
4. Upload file `student-manager.zip`.
5. Bấm **Install Now**.
6. Bấm **Activate Plugin**.

## Cách sử dụng
1. Sau khi kích hoạt plugin, vào menu **Sinh viên** trong trang quản trị.
2. Chọn **Thêm mới**.
3. Nhập:
   - Họ tên sinh viên ở ô tiêu đề.
   - Tiểu sử/Ghi chú ở trình soạn thảo.
   - MSSV, Lớp/Chuyên ngành, Ngày sinh ở Meta Box.
4. Bấm **Publish**.
5. Tạo một Page mới, dán shortcode:

```text
[danh_sach_sinh_vien]
```

6. Xem trang ngoài frontend để kiểm tra bảng danh sách sinh viên.

## Ảnh chụp kết quả
> Sau khi chạy plugin, thêm ảnh chụp vào phần này trước khi nộp.

### 1. Plugin đã kích hoạt
![Plugin Activated](screenshots/plugin-activated.png)

### 2. Menu Sinh viên trong Admin
![Student Menu](screenshots/student-menu.png)

### 3. Form nhập thông tin sinh viên
![Student Form](screenshots/student-form.png)

### 4. Bảng danh sách sinh viên ngoài Frontend
![Student Table](screenshots/student-table.png)
