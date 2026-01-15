# API Architecture Diagram - Bài 6

## 1. Overall Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        CLIENT (Postman, Web, Mobile)             │
└──────────────────────────┬──────────────────────────────────────┘
                           │
                           │ HTTP Request
                           ▼
┌─────────────────────────────────────────────────────────────────┐
│                      LARAVEL APPLICATION                        │
│                                                                 │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │                    routes/api.php                        │  │
│  │  ┌─────────────────┐         ┌──────────────────┐       │  │
│  │  │ POST /register  │         │ GET /posts       │ Auth  │  │
│  │  │ POST /login     │─Public─│ POST /posts      │──────►│  │
│  │  │ POST /refresh   │  Routes│ GET /posts/{id}  │Protected  │
│  │  │ GET /me         │         │ PUT /posts/{id}  │       │  │
│  │  │ POST /logout    │         │ DELETE /posts/{id}       │  │
│  │  └─────────────────┘         └──────────────────┘       │  │
│  └──────────────────────────────────────────────────────────┘  │
│                           │                                     │
│  ┌────────────────────────┴─────────────────────────────────┐  │
│  │                    MIDDLEWARE                            │  │
│  │  ┌─────────────────────────────────────────────────────┐ │  │
│  │  │  auth:api  (JWT Authentication)                     │ │  │
│  │  │  ├─ Check Authorization Header                      │ │  │
│  │  │  ├─ Parse JWT Token                                 │ │  │
│  │  │  ├─ Verify Token Signature                          │ │  │
│  │  │  ├─ Check Token Expiration                          │ │  │
│  │  │  └─ Set Authenticated User                          │ │  │
│  │  └─────────────────────────────────────────────────────┘ │  │
│  └────────────────────────────────────────────────────────────┘  │
│                           │                                     │
│  ┌────────────────────────┴─────────────────────────────────┐  │
│  │                  CONTROLLERS (Api)                       │  │
│  │  ┌──────────────────┐        ┌──────────────────────┐   │  │
│  │  │ AuthController   │        │  PostController      │   │  │
│  │  │ ├─register()     │        │  ├─index()           │   │  │
│  │  │ ├─login()        │        │  ├─store()           │   │  │
│  │  │ ├─me()           │        │  ├─show()            │   │  │
│  │  │ ├─refresh()      │        │  ├─update()          │   │  │
│  │  │ └─logout()       │        │  └─destroy()         │   │  │
│  │  └──────────────────┘        └──────────────────────┘   │  │
│  └────────────────────────────────────────────────────────────┘  │
│                           │                                     │
│  ┌────────────────────────┴─────────────────────────────────┐  │
│  │              FORM REQUESTS (Validation)                  │  │
│  │  ├─ RegisterRequest                                      │  │
│  │  ├─ LoginRequest                                         │  │
│  │  ├─ StorePostRequest                                     │  │
│  │  └─ UpdatePostRequest                                    │  │
│  └────────────────────────────────────────────────────────────┘  │
│                           │                                     │
│  ┌────────────────────────┴─────────────────────────────────┐  │
│  │              MODELS (Eloquent ORM)                       │  │
│  │  ┌──────────────────┐        ┌──────────────────────┐   │  │
│  │  │ User             │        │  Post                │   │  │
│  │  │ ├─id             │        │  ├─id                │   │  │
│  │  │ ├─name           │        │  ├─title             │   │  │
│  │  │ ├─email          │        │  ├─content           │   │  │
│  │  │ ├─password       │        │  ├─user_id (FK)      │   │  │
│  │  │ ├─JWTSubject     │        │  ├─created_at        │   │  │
│  │  │ └─posts()        │        │  └─updated_at        │   │  │
│  │  │   Relationship   │        └──────────────────────┘   │  │
│  │  └──────────────────┘             ▲                      │  │
│  └────────────────────────────────────┼──────────────────────┘  │
│                                       │                         │
│  ┌────────────────────────────────────┴──────────────────────┐  │
│  │           API RESOURCES (Response Formatting)            │  │
│  │  ├─ UserResource                                         │  │
│  │  ├─ PostResource                                         │  │
│  │  └─ PostCollection                                       │  │
│  └────────────────────────────────────────────────────────────┘  │
│                           │                                     │
└───────────────────────────┼─────────────────────────────────────┘
                            │
                            │ JSON Response
                            ▼
                    {
                      "status": true,
                      "data": {...},
                      "message": "...",
                      "pagination": {...}
                    }
```

---

## 2. Authentication Flow

```
┌──────────────┐
│  Client App  │
└──────┬───────┘
       │
       │ 1. POST /api/register
       │    { name, email, password }
       ▼
┌──────────────────────────┐
│  AuthController::register│
└──────┬───────────────────┘
       │
       │ 2. Create User & Hash Password
       ▼
┌──────────────────────────┐
│  User Model              │
│  Implements JWTSubject   │
└──────┬───────────────────┘
       │
       │ 3. Generate JWT Token
       │    using JWTAuth::fromUser()
       ▼
┌──────────────────────────┐
│  JWT Token Generated     │
│  Payload:                │
│  {                       │
│    "sub": 1,  ← user_id │
│    "iat": ...,           │
│    "exp": ...,           │
│    "aud": ...            │
│  }                       │
└──────┬───────────────────┘
       │
       │ 4. Return JSON Response
       │    { token, expires_in }
       ▼
┌──────────────────────────┐
│  Client Stores Token     │
│  (localStorage/cookie)   │
└──────┬───────────────────┘
       │
       │ 5. Subsequent API Calls
       │    Authorization: Bearer {token}
       ▼
┌──────────────────────────┐
│  Middleware: auth:api    │
│  ├─ Extract Token        │
│  ├─ Verify Signature     │
│  ├─ Check Expiration     │
│  └─ Set Auth::user()     │
└──────┬───────────────────┘
       │
       │ 6. Access Protected Resource
       │    auth('api')->user()
       ▼
┌──────────────────────────┐
│  Return Resource/Error   │
└──────────────────────────┘
```

---

## 3. Post CRUD Flow

```
┌─────────────────────────────────────────────────────────────┐
│  Authenticated Request                                      │
│  Authorization: Bearer {token}                             │
└──────────────────────────┬────────────────────────────────┘
                           │
        ┌──────────────────┼──────────────────┐
        │                  │                  │
        ▼                  ▼                  ▼
    GET /posts         POST /posts         PUT /posts/{id}
        │                  │                  │
        ▼                  ▼                  ▼
    index()            store()              update()
        │                  │                  │
        ├─ Validate       ├─ Validate        ├─ Validate
        │                 │                  │
        ├─ Query Posts    ├─ Create Post    ├─ Check Owner
        │   where         │                  │
        │   user_id =     ├─ Fire Event     ├─ Update
        │   auth()->id()   │                  │
        │                 ├─ Return 201      ├─ Return 200
        ├─ Paginate      │                  │
        │   (10 per page) └──────┬───────────┘
        │                        │
        ├─ Return 200    ┌───────┴────────┐
        │                │                │
        └────────┬───────┘          DELETE /posts/{id}
                 │                        │
                 ▼                        ▼
            Response with              destroy()
            Pagination:                   │
            {                             ├─ Check Owner
              total: 5                    │
              per_page: 10               ├─ Delete Post
              current_page: 1             │
              last_page: 1                ├─ Fire Event
              from: 1                     │
              to: 5                       ├─ Return 200
            }                             │
                                          └──────┬─────┘
                                                 │
                                                 ▼
                                            Success
```

---

## 4. Database Schema

```
┌──────────────────────────────┐
│          USERS TABLE          │
├──────────────────────────────┤
│ id (PK)                       │
│ name (varchar)                │
│ email (varchar, unique)       │
│ password (varchar, hashed)    │
│ email_verified_at (datetime)  │
│ remember_token (varchar)      │
│ created_at (timestamp)        │
│ updated_at (timestamp)        │
└──────────┬───────────────────┘
           │
           │ (1:N)
           │
           ▼
┌──────────────────────────────┐
│         POSTS TABLE           │
├──────────────────────────────┤
│ id (PK)                       │
│ title (varchar)               │
│ content (longText)            │
│ user_id (FK → users.id)       │
│ created_at (timestamp)        │
│ updated_at (timestamp)        │
└──────────────────────────────┘
```

---

## 5. Request/Response Cycle

```
CLIENT REQUEST                  LARAVEL PROCESSING              DATABASE
     │                                │                              │
     │─ HTTP Request                  │                              │
     │  (with JWT token)              │                              │
     │                                ▼                              │
     │                        Route Matching                         │
     │                                │                              │
     │                                ▼                              │
     │                        Middleware Stack                       │
     │                        ├─ auth:api                            │
     │                        ├─ Verify JWT                          │
     │                        └─ Set $request->user()                │
     │                                │                              │
     │                                ▼                              │
     │                        FormRequest Validation                 │
     │                                │                              │
     │                                ▼                              │
     │                        Controller Action                      │
     │                                │                              │
     │                                ├──────────────────────────────│
     │                                │                              │
     │                                │      Eloquent Query          │
     │                                │─────────────────────────────►│
     │                                │                              │
     │                                │      Return Model            │
     │                                │◄─────────────────────────────│
     │                                │                              │
     │                                ▼                              │
     │                        Format with Resource                   │
     │                                │                              │
     │                                ▼                              │
     │                        Wrap in Standard Format                │
     │                        {                                       │
     │                          "status": true,                      │
     │                          "data": {...},                       │
     │                          "message": "..."                     │
     │                        }                                       │
     │                                │                              │
     │◄─ JSON Response ───────────────┘                              │
     │
     ▼
  PARSE & RENDER
```

---

## 6. JWT Token Structure

```
┌─────────────────────────────────────────────────────────────────┐
│  eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJ...ImlhdCI6...   │
└─────────────────────────────────────────────────────────────────┘
        │                           │                    │
        │                           │                    │
        ▼                           ▼                    ▼
      HEADER                      PAYLOAD              SIGNATURE
  Base64URL Encoded          Base64URL Encoded      HMACSHA256
        │                           │                    │
        ▼                           ▼                    ▼
    {                           {                  secret + header + payload
      "typ": "JWT",             "sub": 1,          = signature
      "alg": "HS256"            "iss": "...",
    }                           "exp": 1673520000,
                                "iat": 1673516400,
                                "aud": "...",
                                "jti": "..."
                              }
```

---

## 7. Error Handling Flow

```
API Request
    │
    ├─ No Token?
    │   └─► 401 Unauthenticated
    │
    ├─ Invalid Token?
    │   └─► 401 Unauthorized
    │
    ├─ Token Expired?
    │   └─► 401 Token Expired
    │       → Use /refresh to get new token
    │
    ├─ Validation Failed?
    │   └─► 422 Unprocessable Entity
    │       {
    │         "errors": {
    │           "email": ["Email already exists"],
    │           "password": ["Minimum 6 characters"]
    │         }
    │       }
    │
    ├─ Not Found?
    │   └─► 404 Not Found
    │
    ├─ Not Authorized (not owner)?
    │   └─► 403 Forbidden
    │
    ├─ Server Error?
    │   └─► 500 Internal Server Error
    │
    └─ Success?
        └─► 200/201 with data

Every Response:
{
  "status": true/false,
  "data": null/object/array,
  "message": "...",
  "errors": {...}  // if validation
}
```

---

## 8. Directory Structure

```
project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       └── PostController.php
│   │   ├── Requests/
│   │   │   ├── RegisterRequest.php
│   │   │   ├── LoginRequest.php
│   │   │   ├── StorePostRequest.php
│   │   │   └── UpdatePostRequest.php
│   │   ├── Resources/
│   │   │   ├── UserResource.php
│   │   │   ├── PostResource.php
│   │   │   └── PostCollection.php
│   │   └── Middleware/
│   │       └── JwtMiddleware.php (custom, optional)
│   ├── Models/
│   │   ├── User.php (implements JWTSubject)
│   │   └── Post.php
│   └── Providers/
│       └── AppServiceProvider.php
├── routes/
│   ├── api.php
│   └── web.php
├── config/
│   ├── auth.php (api guard with jwt driver)
│   ├── jwt.php (jwt auth config)
│   └── ...
└── database/
    ├── migrations/
    │   ├── create_users_table.php
    │   └── create_posts_table.php
    └── ...
```

---

This architecture follows:
✅ RESTful API principles
✅ MVC Pattern
✅ JWT Authentication standards
✅ Laravel conventions
✅ Clean code structure
