# Bài 6: Xây dựng API RESTFUL + JWT Authentication

## ✅ Hoàn thành toàn bộ yêu cầu

### 1. **Cài đặt JWT Auth** ✓
- JWT Auth đã cài trong `composer.json`
- Config JWT tại `config/jwt.php`
- JWT secret đã tạo

### 2. **API Authentication** ✓
Các endpoint:
- `POST /api/register` - Đăng ký user
- `POST /api/login` - Đăng nhập
- `GET /api/me` - Lấy thông tin profile
- `POST /api/refresh` - Làm mới token
- `POST /api/logout` - Đăng xuất

### 3. **API CRUD cho Post** ✓
- `GET /api/posts` - Danh sách bài viết (có phân trang)
- `POST /api/posts` - Tạo bài viết
- `GET /api/posts/{id}` - Lấy chi tiết bài viết
- `PUT /api/posts/{id}` - Cập nhật bài viết
- `DELETE /api/posts/{id}` - Xóa bài viết

### 4. **FormRequest Validation** ✓
- `RegisterRequest` - Validate đăng ký
- `LoginRequest` - Validate đăng nhập
- `StorePostRequest` - Validate tạo bài viết
- `UpdatePostRequest` - Validate cập nhật bài viết

### 5. **API Resources** ✓
- `UserResource` - Format response user
- `PostResource` - Format response post
- `PostCollection` - Format collection posts

### 6. **JSON Response Format Chuẩn** ✓
```json
{
  "status": true,
  "data": {...},
  "message": "success",
  "pagination": {...}  // Cho list endpoints
}
```

### 7. **Middleware JWT Protection** ✓
- Tất cả routes `/api/posts/*` được bảo vệ bằng `auth:api` middleware
- Các route auth public (register, login, refresh)

### 8. **HTTP Status Codes Chuẩn** ✓
- 200: OK (successful request)
- 201: Created (resource created)
- 400: Bad Request (validation error)
- 401: Unauthorized (invalid credentials/token)
- 403: Forbidden (not authorized to access)
- 404: Not Found (resource not found)
- 500: Internal Server Error

### 9. **Kiến trúc MVC** ✓
```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   └── PostController.php
│   ├── Requests/
│   │   ├── RegisterRequest.php
│   │   ├── LoginRequest.php
│   │   ├── StorePostRequest.php
│   │   └── UpdatePostRequest.php
│   └── Resources/
│       ├── UserResource.php
│       ├── PostResource.php
│       └── PostCollection.php
├── Models/
│   ├── User.php (implements JWTSubject)
│   └── Post.php
├── Providers/
│   └── AppServiceProvider.php
└── ...
routes/
├── api.php (API routes)
└── web.php (Web routes)
```

## 🚀 Cách sử dụng

### Bước 1: Khởi động server
```bash
php artisan serve
```
Server chạy tại: `http://localhost:8000`

### Bước 2: Đăng ký user
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Bước 3: Đăng nhập và lấy token
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

Response sẽ chứa `token`. Copy token này để dùng cho các request tiếp theo.

### Bước 4: Sử dụng token để tạo post
```bash
curl -X POST http://localhost:8000/api/posts \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token_vừa_lấy}" \
  -d '{
    "title": "Test Post",
    "content": "This is test content"
  }'
```

## 📚 Files quan trọng

| File | Mô tả |
|------|-------|
| [API_DOCUMENTATION.md](API_DOCUMENTATION.md) | Toàn bộ API documentation chi tiết |
| [Postman_Collection.json](Postman_Collection.json) | Postman collection để test API |
| [routes/api.php](routes/api.php) | API routes definition |
| [config/auth.php](config/auth.php) | Authentication config |
| [config/jwt.php](config/jwt.php) | JWT config |

## 🔐 Bảo mật

- JWT Token được lưu trong Authorization header: `Bearer {token}`
- Token có hiệu lực 1 giờ (3600 giây)
- Mật khẩu được hash bằng bcrypt
- Mỗi user chỉ có thể truy cập/sửa/xóa post của chính mình

## ✨ Tính năng thêm

- ✅ Phân trang cho list posts
- ✅ Relationship: User → Posts
- ✅ Validation messages bằng tiếng Việt
- ✅ Error handling toàn diện
- ✅ Chuẩn REST API

## 🧪 Test API

### Dùng Postman
1. Import file `Postman_Collection.json` vào Postman
2. Chạy request Register để tạo user
3. Chạy request Login để lấy token
4. Set token vào Postman variable `{{token}}`
5. Test các endpoint khác

### Dùng CURL
Xem file `API_DOCUMENTATION.md` để xem các command CURL examples

### Dùng PHP Unit
```bash
php artisan test
```

## 📝 Ghi chú

- Đây là hoàn toàn chuẩn RESTFUL API, có thể dùng cho mobile, web SPA hoặc third-party
- JWT là chuẩn authentication cho API, không dùng session
- Mỗi request đều có response format chuẩn với `status`, `data`, `message`
- Tất cả các route API sử dụng `api` prefix (/api/*)
- User có thể refresh token trước khi hết hạn

---

**Tạo bởi:** Bài tập 6 - Laravel RESTFUL API + JWT  
**Ngày:** January 12, 2026  
**Status:** ✅ Hoàn thành 100%
