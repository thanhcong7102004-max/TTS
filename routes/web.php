<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::prefix('contact')->name('contact.')->group(function () {

    // GET: hiển thị form
    Route::get('/', function () {
        return view('contact');
    })->name('form');

    // POST: xử lý form
    Route::post('/', function (Request $request) {

        $name = $request->name;
        $email = $request->email;

        return "
            <h1>Thông tin đã gửi</h1>
            <p>Tên: $name</p>
            <p>Email: $email</p>
        ";
    })->name('submit');

});
