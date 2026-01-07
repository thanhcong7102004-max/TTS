<?php

use Illuminate\Support\Facades\Route;

Route::get('/user/{id}', function ($id) {

    $users = [
        ['id' => 1, 'name' => 'Trần Văn A', 'gender' => 'Nam'],
        ['id' => 2, 'name' => 'Nguyễn Thị B', 'gender' => 'Nữ'],
        ['id' => 3, 'name' => 'Lê Văn C', 'gender' => 'Nam'],
    ];

    $user = collect($users)->firstWhere('id', (int)$id);

    if (!$user) {
        abort(404, 'Người dùng không tồn tại');
    }

    return view('user', compact('user'));
});
