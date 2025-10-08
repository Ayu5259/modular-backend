<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome'); // صفحه عمومی

// هرچی اینجاست فقط برای کاربر لاگین‌شده بازه
Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});

Route::post('/tokens/create', function (\Illuminate\Http\Request $request) {
    $token = $request->user()->createToken(
        $request->input('token_name', 'personal')
    )->plainTextToken;

    return back()->with('token', $token);
})->middleware('auth')->name('tokens.create');
