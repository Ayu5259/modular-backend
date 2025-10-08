@extends('layouts.app')
@section('title','ورود')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">ورود</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="block mb-1">ایمیل</label>
            <input name="email" type="email" required class="w-full border rounded p-2" autofocus>
            @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="mb-3">
            <label class="block mb-1">رمز عبور</label>
            <input name="password" type="password" required class="w-full border rounded p-2">
            @error('password')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="remember" class="mr-2"> مرا به‌خاطر بسپار
            </label>
        </div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">ورود</button>
    </form>
</div>
@endsection