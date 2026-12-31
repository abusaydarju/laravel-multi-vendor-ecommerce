<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Laravel Multi-Vendor E-commerce')</title>
<script src="https://cdn.tailwindcss.com"></script>
{{-- Tracking hooks: placeholder IDs from config/shop.php; set real IDs in .env --}}
<script>window.dataLayer = window.dataLayer || []; @foreach(session('data_layer',[]) as $e) window.dataLayer.push(@json($e)); @endforeach</script>
</head><body class="bg-gray-50 text-gray-900">
<header class="bg-white shadow"><div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap gap-4 items-center">
<a href="{{ route('home') }}" class="font-bold text-lg">Multi-Vendor Demo</a>
<form action="{{ route('home') }}" class="flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="Search products" class="border rounded px-3 py-1"><button class="bg-gray-900 text-white px-3 py-1 rounded">Search</button></form>
<nav class="ml-auto flex gap-4 text-sm">
<a href="{{ route('cart.index') }}">Cart</a>
@auth
 @if(auth()->user()->role==='admin')<a href="{{ route('admin.dashboard') }}">Admin</a>@endif
 @if(auth()->user()->role==='vendor')<a href="{{ route('vendor.dashboard') }}">Seller Centre</a>@endif
 <form method="POST" action="{{ route('logout') }}">@csrf<button>Logout ({{ auth()->user()->name }})</button></form>
@else <a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Register</a><a href="{{ route('vendor.register') }}">Become a Seller</a> @endauth
</nav></div></header>
<main class="max-w-6xl mx-auto px-4 py-8">
@if(session('success'))<div class="bg-green-100 border border-green-300 rounded p-3 mb-4">{{ session('success') }}</div>@endif
@if(session('error'))<div class="bg-red-100 border border-red-300 rounded p-3 mb-4">{{ session('error') }}</div>@endif
@if($errors->any())<div class="bg-red-100 border border-red-300 rounded p-3 mb-4"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
@yield('content')</main>
<footer class="text-center text-sm text-gray-500 py-8">Showcase demo by Abu Sayd · Laravel Doctor · Fake demo data only</footer>
</body></html>
