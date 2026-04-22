<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Selamat Datang';
});

Route::get('/hello', function () {
    return 'Hello World';
});

Route::get('/world', function () {
    return 'World';
});

Route::get('/about', function () {
    return 'NIM: 244107020075 | Nama: Keenan Raditya Prasaja';
});
Route::get('/user/{name}', function ($name) {
    return 'Nama saya ' . $name;
});
Route::get('/posts/{post}/comments/{comment}', function ($post, $comment) {
    return 'Pos ke-' . $post . ' Komentar ke-' . $comment;
});
Route::get('/articles/{id}', function ($id) {
    return 'Halaman Artikel dengan ID ' . $id;
});
Route::get('/user/{name?}', function ($name = 'John') {
    return 'Nama saya ' . $name;
});
Route::get('/user/profile', function () {
    return 'Ini halaman profile';
})->name('profile');
Route::prefix('admin')->group(function () {
    Route::get('/user', function () {
        return 'Admin User';
    });

    Route::get('/post', function () {
        return 'Admin Post';
    });

    Route::get('/event', function () {
        return 'Admin Event';
    });
});
Route::redirect('/here', '/there');

Route::get('/there', function () {
    return 'Kamu diarahkan ke sini';
});
Route::view('/welcome', 'welcome');
use App\Http\Controllers\UserController;

Route::get('/user-controller', [UserController::class, 'index']);