@extends('layouts.app')
@section('title','ثبت‌نام')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">ثبت‌نام</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="block mb-1">نام</label>
            <input name="name" required class="w-full border rounded p-2">
            @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="mb-3">
            <label class="block mb-1">ایمیل</label>
            <input name="email" type="email" required class="w-full border rounded p-2">
            @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="mb-3">
            <label class="block mb-1">رمز عبور</label>
            <input name="password" type="password" required class="w-full border rounded p-2">
            @error('password')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="mb-3">
            <label class="block mb-1">تأیید رمز</label>
            <input name="password_confirmation" type="password" required class="w-full border rounded p-2">
        </div>
        <button class="bg-green-600 text-white px-4 py-2 rounded">ثبت‌نام</button>
    </form>
</div>
@endsection