# API Documentation - Bài 6: RESTFUL API với JWT Authentication

## Base URL
```
http://localhost:8000/api
```

## 1. Authentication API

### Register
- **URL**: `POST /api/register`
- **Public**: Không cần token
- **Request Body**:
```json
{
  "name": "Nguyễn Văn A",
  "email": "user@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```
- **Response** (201):
```json
{
  "status": true,
  "data": {
    "user": {
      "id": 1,
      "name": "Nguyễn Văn A",
      "email": "user@example.com",
      "created_at": "2026-01-12T10:00:00.000000Z",
      "updated_at": "2026-01-12T10:00:00.000000Z"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "Bearer",
    "expires_in": 3600
  },
  "message": "Đăng ký thành công"
}
```

### Login
- **URL**: `POST /api/login`
- **Public**: Không cần token
- **Request Body**:
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```
- **Response** (200):
```json
{
  "status": true,
  "data": {
    "user": {...},
    "token": "...",
    "token_type": "Bearer",
    "expires_in": 3600
  },
  "message": "Đăng nhập thành công"
}
```

### Get Profile (Me)
- **URL**: `GET /api/me`
- **Protected**: Cần Bearer Token
- **Header**: `Authorization: Bearer {token}`
- **Response** (200):
```json
{
  "status": true,
  "data": {
    "id": 1,
    "name": "Nguyễn Văn A",
    "email": "user@example.com",
    "created_at": "2026-01-12T10:00:00.000000Z",
    "updated_at": "2026-01-12T10:00:00.000000Z"
  },
  "message": "Thành công"
}
```

### Refresh Token
- **URL**: `POST /api/refresh`
- **Protected**: Cần Bearer Token
- **Header**: `Authorization: Bearer {token}`
- **Response** (200):
```json
{
  "status": true,
  "data": {
    "token": "new_token...",
    "token_type": "Bearer",
    "expires_in": 3600
  },
  "message": "Làm mới token thành công"
}
```

### Logout
- **URL**: `POST /api/logout`
- **Protected**: Cần Bearer Token
- **Header**: `Authorization: Bearer {token}`
- **Response** (200):
```json
{
  "status": true,
  "data": null,
  "message": "Đăng xuất thành công"
}
```

---

## 2. Posts CRUD API

### List All Posts (Của user hiện tại)
- **URL**: `GET /api/posts`
- **Protected**: Cần Bearer Token
- **Header**: `Authorization: Bearer {token}`
- **Query Parameters**: `?page=1&per_page=10`
- **Response** (200):
```json
{
  "status": true,
  "data": [
    {
      "id": 1,
      "title": "First Post",
      "content": "Post content here",
      "user_id": 1,
      "user": {
        "id": 1,
        "name": "Nguyễn Văn A",
        "email": "user@example.com",
        "created_at": "2026-01-12T10:00:00.000000Z",
        "updated_at": "2026-01-12T10:00:00.000000Z"
      },
      "created_at": "2026-01-12T10:00:00.000000Z",
      "updated_at": "2026-01-12T10:00:00.000000Z"
    }
  ],
  "pagination": {
    "total": 1,
    "per_page": 10,
    "current_page": 1,
    "last_page": 1,
    "from": 1,
    "to": 1
  },
  "message": "Lấy danh sách bài viết thành công"
}
```

### Create Post
- **URL**: `POST /api/posts`
- **Protected**: Cần Bearer Token
- **Header**: `Authorization: Bearer {token}`
- **Request Body**:
```json
{
  "title": "My First Blog Post",
  "content": "This is the content of my blog post..."
}
```
- **Response** (201):
```json
{
  "status": true,
  "data": {
    "id": 1,
    "title": "My First Blog Post",
    "content": "This is the content of my blog post...",
    "user_id": 1,
    "user": null,
    "created_at": "2026-01-12T10:00:00.000000Z",
    "updated_at": "2026-01-12T10:00:00.000000Z"
  },
  "message": "Tạo bài viết thành công"
}
```

### Get Single Post
- **URL**: `GET /api/posts/{id}`
- **Protected**: Cần Bearer Token
- **Header**: `Authorization: Bearer {token}`
- **Response** (200):
```json
{
  "status": true,
  "data": {
    "id": 1,
    "title": "My First Blog Post",
    "content": "This is the content of my blog post...",
    "user_id": 1,
    "user": null,
    "created_at": "2026-01-12T10:00:00.000000Z",
    "updated_at": "2026-01-12T10:00:00.000000Z"
  },
  "message": "Lấy bài viết thành công"
}
```

### Update Post
- **URL**: `PUT /api/posts/{id}`
- **Protected**: Cần Bearer Token
- **Header**: `Authorization: Bearer {token}`
- **Request Body**:
```json
{
  "title": "Updated Title",
  "content": "Updated content..."
}
```
- **Response** (200):
```json
{
  "status": true,
  "data": {
    "id": 1,
    "title": "Updated Title",
    "content": "Updated content...",
    "user_id": 1,
    "user": null,
    "created_at": "2026-01-12T10:00:00.000000Z",
    "updated_at": "2026-01-12T10:35:00.000000Z"
  },
  "message": "Cập nhật bài viết thành công"
}
```

### Delete Post
- **URL**: `DELETE /api/posts/{id}`
- **Protected**: Cần Bearer Token
- **Header**: `Authorization: Bearer {token}`
- **Response** (200):
```json
{
  "status": true,
  "data": null,
  "message": "Xóa bài viết thành công"
}
```

---

## 3. Error Responses

### Validation Error (400)
```json
{
  "status": false,
  "data": null,
  "message": "Validation errors",
  "errors": {
    "email": ["Email đã tồn tại"],
    "password": ["Mật khẩu tối thiểu 6 ký tự"]
  }
}
```

### Unauthorized (401)
```json
{
  "status": false,
  "data": null,
  "message": "Email hoặc mật khẩu không chính xác"
}
```

### Forbidden (403)
```json
{
  "status": false,
  "data": null,
  "message": "Bạn không có quyền xem bài viết này"
}
```

### Not Found (404)
```json
{
  "status": false,
  "data": null,
  "message": "Không tìm thấy bài viết"
}
```

### Server Error (500)
```json
{
  "status": false,
  "data": null,
  "message": "Lỗi: {error_message}"
}
```

---

## 4. HTTP Status Codes
- `200`: Success - OK
- `201`: Success - Created
- `400`: Bad Request - Validation Error
- `401`: Unauthorized - Invalid Credentials / Token Expired
- `403`: Forbidden - Not Authorized to Access
- `404`: Not Found - Resource Not Found
- `500`: Internal Server Error

---

## 5. Cách sử dụng với Postman

### 1. Register
1. New Request → POST
2. URL: `http://localhost:8000/api/register`
3. Body → raw → JSON:
```json
{
  "name": "Test User",
  "email": "test@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### 2. Login
1. New Request → POST
2. URL: `http://localhost:8000/api/login`
3. Body → raw → JSON:
```json
{
  "email": "test@example.com",
  "password": "password123"
}
```
4. Copy token từ response

### 3. Create Post (Protected)
1. New Request → POST
2. URL: `http://localhost:8000/api/posts`
3. Headers:
   - Key: `Authorization`
   - Value: `Bearer {token_vừa_lấy}`
4. Body → raw → JSON:
```json
{
  "title": "Test Post",
  "content": "This is test content"
}
```

---

## 6. Cấu trúc Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── AuthController.php        ← Authentication logic
│   │       └── PostController.php        ← CRUD logic
│   ├── Requests/
│   │   ├── RegisterRequest.php           ← Validation register
│   │   ├── LoginRequest.php              ← Validation login
│   │   ├── StorePostRequest.php          ← Validation create post
│   │   └── UpdatePostRequest.php         ← Validation update post
│   └── Resources/
│       ├── UserResource.php              ← Format user response
│       ├── PostResource.php              ← Format post response
│       └── PostCollection.php            ← Format posts collection
├── Models/
│   ├── User.php                          ← Implements JWTSubject
│   └── Post.php                          ← CRUD model
└── Providers/
    └── AppServiceProvider.php
```

---

## 7. JSON Response Format Chuẩn
```json
{
  "status": true,           // boolean
  "data": {...},            // mixed (object, array, null)
  "message": "...",         // string
  "pagination": {...}       // optional for list endpoints
}
```

---

## 8. JWT Authentication Flow

1. **Register/Login** → Nhận token
2. **Gửi request** → Header: `Authorization: Bearer {token}`
3. **Middleware** → Xác thực token
4. **Access resource** → Nếu token hợp lệ
5. **Refresh token** → Khi token sắp hết hạn (expires_in = 3600s)
6. **Logout** → Invalidate token

---

## 9. Middleware JWT Protection

Tất cả các routes `/api/posts/*` được bảo vệ bằng middleware `auth:api`

Nếu không có token hoặc token không hợp lệ, server sẽ trả về:
```json
{
  "message": "Unauthenticated"
}
```

---

## 10. Test Commands (CURL)

### Register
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

### Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

### Create Post
```bash
curl -X POST http://localhost:8000/api/posts \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "title": "Test Post",
    "content": "Test content"
  }'
```

---

**Lưu ý**: Token có hiệu lực trong **1 giờ (3600 giây)**. Sử dụng endpoint `/refresh` để lấy token mới.
