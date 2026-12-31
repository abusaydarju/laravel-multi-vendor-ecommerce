@extends('layouts.app')@section('content')
<h1 class="text-3xl font-bold mb-2">Laravel Multi-Vendor E-commerce</h1>
<p class="text-gray-600 mb-6">Vendor marketplace demo with COD checkout, order split, commission and payout management.</p>
<div class="flex gap-2 mb-6"><a class="px-3 py-1 bg-white border rounded" href="{{ route('home') }}">All</a>
@foreach($categories as $c)<a class="px-3 py-1 bg-white border rounded" href="{{ route('home',['category'=>$c->slug]) }}">{{ $c->name }}</a>@endforeach</div>
<div class="grid md:grid-cols-3 gap-4">
@forelse($products as $p)<div class="bg-white rounded shadow p-4">
<p class="text-xs text-gray-500">{{ $p->category->name }} · {{ $p->vendor->shop_name }}</p>
<h2 class="font-semibold text-lg"><a href="{{ route('products.show',$p) }}">{{ $p->name }}</a></h2>
<p class="text-gray-600 text-sm">{{ Str::limit($p->description,90) }}</p>
<p class="font-bold mt-2">৳{{ number_format($p->price) }}</p>
<form method="POST" action="{{ route('cart.store') }}" class="mt-3">@csrf<input type="hidden" name="product_id" value="{{ $p->id }}">
<button class="bg-gray-900 text-white px-4 py-2 rounded">Add to Cart</button></form></div>
@empty<p>No products found.</p>@endforelse</div>
<div class="mt-6">{{ $products->links() }}</div>@endsection
