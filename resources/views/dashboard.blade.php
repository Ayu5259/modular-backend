@extends('layouts.app')
@section('title','داشبورد')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">سلام، {{ auth()->user()->name }}</h1>
    <p>اینجا داشبورد بک‌اند بلاگ خواهد بود.</p>
</div>
@endsection
@if(session('token'))
<div class="bg-green-100 p-3 rounded mb-3">
    <div class="font-mono break-all">{{ session('token') }}</div>
    <p class="text-xs mt-1">این توکن را فقط یک‌بار می‌بینی؛ امن نگهش دار.</p>
</div>
@endif

<form method="POST" action="{{ route('tokens.create') }}" class="mt-4">
    @csrf
    <input name="token_name" class="border p-2 rounded" placeholder="نام توکن (اختیاری)">
    <button class="bg-indigo-600 text-white px-3 py-2 rounded">ساخت توکن API</button>
</form>