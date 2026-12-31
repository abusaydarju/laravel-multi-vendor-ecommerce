@extends('layouts.app')@section('content')
<div class="max-w-md mx-auto bg-white rounded shadow p-6"><h1 class="text-2xl font-bold mb-2">Become a Seller</h1>
<p class="text-sm text-gray-600 mb-4">Commission {{ config('shop.default_commission_rate') }}% · Shop starts after admin approval.</p>
<form method="POST" action="{{ route('vendor.register') }}" class="space-y-3">@csrf
<input name="name" required placeholder="Your name" class="w-full border rounded px-3 py-2">
<input name="shop_name" required placeholder="Shop name" class="w-full border rounded px-3 py-2">
<input type="email" name="email" required placeholder="Email" class="w-full border rounded px-3 py-2">
<input name="phone" required placeholder="Phone" class="w-full border rounded px-3 py-2">
<input name="address" placeholder="Pickup address" class="w-full border rounded px-3 py-2">
<input type="password" name="password" required placeholder="Password" class="w-full border rounded px-3 py-2">
<input type="password" name="password_confirmation" required placeholder="Confirm password" class="w-full border rounded px-3 py-2">
<button class="bg-gray-900 text-white px-5 py-2 rounded w-full">Register Shop</button></form></div>@endsection
