<?php


use App\Http\Controllers\PageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\WelcomeController;

Route::get('/hello', [WelcomeController::class, 'hello']);
Route::get('/greeting', [WelcomeController::class, 'greeting']);
Route::get('/world', function () {
    return 'World';
});

Route::get('/user/{name}', function ($name) {
    return 'Nama saya ' . $name;
});
Route::get('/posts/{post}/comments/{comment}', function ($post, $comment) {
    return 'Pos ke-' . $post . ' Komentar ke-' . $comment;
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
Route::get('/', HomeController::class);
Route::get('/about', AboutController::class);
Route::get('/articles/{id}', ArticleController::class);
Route::resource('photos', PhotoController::class)->only([
    'index', 'show'
]);

Route::resource('photos', PhotoController::class)->except([
    'create', 'store', 'update', 'destroy'
]);