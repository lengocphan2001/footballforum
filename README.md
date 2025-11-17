# ⚽ Football Forum

Website forum bóng đá được xây dựng bằng Laravel với các chức năng đăng ký, đăng nhập, đăng bài, bình luận và lượt thích.

## Tính năng

- ✅ Đăng ký và đăng nhập người dùng
- ✅ Đăng bài viết mới
- ✅ Xem danh sách bài viết
- ✅ Xem chi tiết bài viết
- ✅ Chỉnh sửa và xóa bài viết (chỉ chủ bài viết)
- ✅ Bình luận trên bài viết
- ✅ Xóa bình luận (chỉ chủ bình luận)
- ✅ Thích/bỏ thích bài viết
- ✅ Hiển thị số lượt thích và bình luận

## Yêu cầu hệ thống

- PHP >= 8.2
- Composer
- MySQL >= 5.7 hoặc MariaDB >= 10.3
- Node.js và NPM (cho frontend assets)

## Cài đặt

1. **Clone repository hoặc tải xuống dự án**

2. **Cài đặt dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Tạo file `.env`:**
   ```bash
   cp .env.example .env
   ```

4. **Cấu hình database trong file `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=football_forum
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Tạo database:**
   ```sql
   CREATE DATABASE football_forum;
   ```

6. **Tạo application key:**
   ```bash
   php artisan key:generate
   ```

7. **Chạy migrations:**
   ```bash
   php artisan migrate
   ```

8. **Build frontend assets:**
   ```bash
   npm run build
   ```

9. **Khởi động server:**
   ```bash
   php artisan serve
   ```

10. **Truy cập ứng dụng:**
    - Mở trình duyệt và vào: `http://localhost:8000`

## Cấu trúc Database

### Bảng `users`
- id
- name
- email
- password
- timestamps

### Bảng `posts`
- id
- user_id (foreign key)
- title
- content
- timestamps

### Bảng `comments`
- id
- user_id (foreign key)
- post_id (foreign key)
- content
- timestamps

### Bảng `likes`
- id
- user_id (foreign key)
- post_id (foreign key)
- timestamps
- unique constraint trên (user_id, post_id)

## Routes

- `GET /` - Trang chủ (redirect đến danh sách bài viết)
- `GET /posts` - Danh sách bài viết
- `GET /posts/create` - Form đăng bài mới (yêu cầu đăng nhập)
- `POST /posts` - Lưu bài viết mới
- `GET /posts/{id}` - Chi tiết bài viết
- `GET /posts/{id}/edit` - Form chỉnh sửa bài viết (yêu cầu đăng nhập, chỉ chủ bài viết)
- `PUT /posts/{id}` - Cập nhật bài viết
- `DELETE /posts/{id}` - Xóa bài viết
- `GET /login` - Form đăng nhập
- `POST /login` - Xử lý đăng nhập
- `GET /register` - Form đăng ký
- `POST /register` - Xử lý đăng ký
- `POST /logout` - Đăng xuất
- `POST /posts/{post}/comments` - Thêm bình luận
- `DELETE /comments/{comment}` - Xóa bình luận
- `POST /posts/{post}/likes/toggle` - Thích/bỏ thích bài viết

## Sử dụng

1. **Đăng ký tài khoản mới:**
   - Vào `/register`
   - Điền thông tin và đăng ký

2. **Đăng nhập:**
   - Vào `/login`
   - Nhập email và mật khẩu

3. **Đăng bài viết:**
   - Sau khi đăng nhập, click "Đăng bài"
   - Điền tiêu đề và nội dung
   - Click "Đăng bài"

4. **Bình luận:**
   - Vào trang chi tiết bài viết
   - Viết bình luận và click "Gửi bình luận"

5. **Thích bài viết:**
   - Vào trang chi tiết bài viết
   - Click nút "Thích" để thích/bỏ thích

## Công nghệ sử dụng

- **Backend:** Laravel 12
- **Database:** MySQL
- **Frontend:** Blade Templates, Tailwind CSS
- **Authentication:** Laravel Auth

## License

MIT License
