@extends('layouts.app')@section('content')
<p class="text-sm text-gray-500">{{ $product->category->name }} · Sold by {{ $product->vendor->shop_name }}</p>
<h1 class="text-3xl font-bold">{{ $product->name }}</h1><p class="my-4">{{ $product->description }}</p>
<p class="text-2xl font-bold">৳{{ number_format($product->price) }}</p><p class="text-sm">Stock: {{ $product->stock }}</p>
<form method="POST" action="{{ route('cart.store') }}" class="mt-4 flex gap-2">@csrf<input type="hidden" name="product_id" value="{{ $product->id }}">
<input type="number" name="quantity" value="1" min="1" class="border rounded px-3 py-2 w-24">
<button class="bg-gray-900 text-white px-4 py-2 rounded">Add to Cart</button></form>@endsection
