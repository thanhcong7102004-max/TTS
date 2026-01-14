<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User</title>
</head>
<body>
    <h1>Thông tin người dùng</h1>
    <p>ID: {{ $user['id'] }}</p>
    <p>Tên: {{ $user['name'] }}</p>
    <p>Giới tính: {{ $user['gender'] }}</p>
</body>
</html>
