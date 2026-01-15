# Quick Start Guide - API Testing

## 1️⃣ Khởi động Server
```bash
cd c:\xampp\htdocs\TTS\bai6
php artisan serve
```
✅ Server chạy tại: `http://localhost:8000`

---

## 2️⃣ Test dengan Postman (Dễ nhất)

### Download Postman
- Tải tại: https://www.postman.com/downloads/
- Hoặc dùng web version: https://web.postman.co/

### Import Collection
1. Mở Postman
2. Click **Import**
3. Upload file: `Postman_Collection.json` (trong project)
4. Bấm **Import**

### Chạy requests
1. **Register** 
   - Thay đổi email/password nếu muốn
   - Bấm **Send**
   - Copy **token** từ response

2. **Login**
   - Thay đổi email/password  
   - Bấy **Send**
   - Copy **token** từ response

3. **Trong Postman Environment**
   - Click vào tab **Variables** ở trên
   - Paste token vào `token` variable
   - Lưu

4. **Create Post**
   - Click request: `Posts > Create Post`
   - Thay đổi title/content nếu muốn
   - Bấm **Send** ✅

5. **List Posts**
   - Click request: `Posts > List Posts`
   - Bấm **Send** ✅

6. **Các request khác**
   - Lặp lại process tương tự

---

## 3️⃣ Test với CURL (Command Line)

### 1. Đăng ký
```bash
curl -X POST http://localhost:8000/api/register ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Test\",\"email\":\"test@example.com\",\"password\":\"password123\",\"password_confirmation\":\"password123\"}"
```

Lưu `token` từ response.

### 2. Đăng nhập
```bash
curl -X POST http://localhost:8000/api/login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"test@example.com\",\"password\":\"password123\"}"
```

Lưu `token`.

### 3. Tạo post
```bash
curl -X POST http://localhost:8000/api/posts ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer {token}" ^
  -d "{\"title\":\"My Post\",\"content\":\"Post content here\"}"
```

### 4. Lấy danh sách post
```bash
curl -X GET http://localhost:8000/api/posts ^
  -H "Authorization: Bearer {token}"
```

### 5. Lấy thông tin user
```bash
curl -X GET http://localhost:8000/api/me ^
  -H "Authorization: Bearer {token}"
```

### 6. Cập nhật post
```bash
curl -X PUT http://localhost:8000/api/posts/1 ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer {token}" ^
  -d "{\"title\":\"Updated Title\",\"content\":\"Updated content\"}"
```

### 7. Xóa post
```bash
curl -X DELETE http://localhost:8000/api/posts/1 ^
  -H "Authorization: Bearer {token}"
```

---

## 4️⃣ Test với PHP Artisan Tinker

```bash
php artisan tinker
```

```php
// Tạo user
$user = App\Models\User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password123')
]);

// Tạo token
$token = auth('api')->login($user);

// Từ bây giờ có thể dùng token này
dd($token);
```

---

## 5️⃣ Test với Vscode REST Client Extension

### Cài đặt
- Tìm "REST Client" trong VS Code extensions
- Cài đặt từ REST Client

### Tạo file test.http
```http
### Register
POST http://localhost:8000/api/register
Content-Type: application/json

{
  "name": "Test User",
  "email": "test@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}

### Login
POST http://localhost:8000/api/login
Content-Type: application/json

{
  "email": "test@example.com",
  "password": "password123"
}

### List Posts
GET http://localhost:8000/api/posts
Authorization: Bearer YOUR_TOKEN_HERE

### Create Post
POST http://localhost:8000/api/posts
Content-Type: application/json
Authorization: Bearer YOUR_TOKEN_HERE

{
  "title": "Test Post",
  "content": "Test content"
}
```

Nhấn **Send Request** ở trên mỗi request để test.

---

## 6️⃣ Response Examples

### ✅ Success - Register (201)
```json
{
  "status": true,
  "data": {
    "user": {
      "id": 1,
      "name": "Test User",
      "email": "test@example.com",
      "created_at": "2026-01-12T10:00:00.000000Z",
      "updated_at": "2026-01-12T10:00:00.000000Z"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "Bearer",
    "expires_in": 3600
  },
  "message": "Đăng ký thành công"
}
```

### ❌ Error - Invalid Email (422)
```json
{
  "status": false,
  "data": null,
  "message": "Validation errors",
  "errors": {
    "email": [
      "Email đã tồn tại"
    ]
  }
}
```

### ❌ Error - No Token (401)
```json
{
  "message": "Unauthenticated"
}
```

---

## 7️⃣ Troubleshooting

### ❓ "Unauthenticated" error
- Kiểm tra token có hợp lệ không
- Kiểm tra Authorization header format: `Bearer {token}`
- Làm mới token bằng `/refresh` endpoint

### ❓ CORS error (nếu test từ frontend)
- Cần cài `laravel-cors` package
- Hoặc enable CORS trong `AppServiceProvider`

### ❓ "Token expired"
- Sử dụng endpoint `/refresh` để lấy token mới
- Token có hiệu lực 1 giờ

### ❓ "500 error"
- Kiểm tra `.env` file có đúng không
- Chạy `php artisan migrate` để tạo database
- Kiểm tra `storage/logs/laravel.log` để xem chi tiết lỗi

---

## 8️⃣ Database

### Xem dữ liệu
```bash
# Database: SQLite hoặc MySQL (tuỳ config)
# File: database/database.sqlite (SQLite)
```

### Reset database
```bash
php artisan migrate:refresh
```

### Seed data (tạo sample data)
```bash
php artisan db:seed
```

---

## 9️⃣ Debugging

### Enable Query Log
```php
// Trong terminal
php artisan tinker

// Hoặc thêm vào AppServiceProvider.php
\DB::listen(function ($query) {
    \Log::info($query->sql);
    \Log::info($query->bindings);
});
```

### Check logs
```bash
tail -f storage/logs/laravel.log
```

---

## 🔟 Token Format

### Decode JWT Token (online)
Vào: https://jwt.io/  
Paste token vào **Encoded** box  
Xem payload, header, signature

---

## Có vấn đề gì?
- Xem file `API_DOCUMENTATION.md` để chi tiết
- Xem `IMPLEMENTATION_SUMMARY.md` để tóm tắt
- Kiểm tra `routes/api.php` để xem routes
- Kiểm tra controllers trong `app/Http/Controllers/Api/`

---

**Happy Testing! 🚀**
