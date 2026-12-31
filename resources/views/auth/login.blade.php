@extends('layouts.app')@section('content')
<div class="max-w-md mx-auto bg-white rounded shadow p-6"><h1 class="text-2xl font-bold mb-4">Login</h1>
<form method="POST" action="{{ route('login') }}" class="space-y-3">@csrf

<input type="email" name="email" required placeholder="Email" class="w-full border rounded px-3 py-2">
<input type="password" name="password" required placeholder="Password" class="w-full border rounded px-3 py-2">

<button class="bg-gray-900 text-white px-5 py-2 rounded w-full">Login</button></form><p class="text-sm mt-3">Demo: admin@example.com / vendor1@example.com / customer@example.com — password: password</p></div>@endsection
