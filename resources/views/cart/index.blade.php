@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold mb-4">Cart</h1>
@forelse($lines as $l)<div class="bg-white rounded shadow p-4 mb-3 flex justify-between">
<span>{{ $l['product']->name }} × {{ $l['quantity'] }} <small>({{ $l['product']->vendor->shop_name }})</small></span>
<span>৳{{ number_format($l['line_total']) }}</span>
<form method="POST" action="{{ route('cart.destroy',$l['product']->id) }}">@csrf @method('DELETE')<button class="text-red-600">Remove</button></form></div>
@empty<p>Your cart is empty.</p>@endforelse
@if($lines->isNotEmpty())<p class="font-bold">Subtotal: ৳{{ number_format($subtotal) }}</p>
<a href="{{ route('checkout.create') }}" class="inline-block mt-4 bg-green-700 text-white px-5 py-2 rounded">COD Checkout</a>@endif @endsection
