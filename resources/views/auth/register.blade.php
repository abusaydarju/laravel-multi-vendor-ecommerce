@extends('layouts.app')@section('content')
<div class="max-w-md mx-auto bg-white rounded shadow p-6"><h1 class="text-2xl font-bold mb-4">Register</h1>
<form method="POST" action="{{ route('register') }}" class="space-y-3">@csrf
<input name="name" required placeholder="Name" class="w-full border rounded px-3 py-2">
<input type="email" name="email" required placeholder="Email" class="w-full border rounded px-3 py-2"><input name="phone" placeholder="Phone (optional)" class="w-full border rounded px-3 py-2">
<input type="password" name="password" required placeholder="Password" class="w-full border rounded px-3 py-2">
<input type="password" name="password_confirmation" required placeholder="Confirm password" class="w-full border rounded px-3 py-2">
<button class="bg-gray-900 text-white px-5 py-2 rounded w-full">Register</button></form></div>@endsection
