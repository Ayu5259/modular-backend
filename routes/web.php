<?php

use Illuminate\Support\Facades\Route;

Route::view('/', function () {
    return 'Home Page';
})->name('home');

Route::get('/search', function (string $query) {
    return "Search results for: " . $query;
})->name('search');

Route::get('/posts', function () {
    return "List of posts";
})->name('posts.index');
