<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Главная страница через контроллер
Route::get('/', [PageController::class, 'home'])
    ->name('home');

// Приветствие через контроллер
Route::get('/hello/{name?}', [PageController::class, 'hello'])
    ->name('hello');

// Пользователь через контроллер
Route::get('/user/{id}', [PageController::class, 'show'])
    ->whereNumber('id');

// Остальные маршруты из предыдущей работы
Route::get('/about', function () {
    return 'Страница о нашем проекте';
});

Route::get('/posts/{post}/comments/{comment}', function (string $post, string $comment) {
    return "Статья №{$post}, комментарий №{$comment}";
});

Route::get('/posts/{id}', function (string $id) {
    return 'Просмотр статьи №' . $id;
})->whereNumber('id')->name('posts.show');