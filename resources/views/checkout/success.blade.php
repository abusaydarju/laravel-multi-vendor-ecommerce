@extends('layouts.app')@section('content')
<h1 class="text-2xl font-bold text-green-700">Order placed successfully</h1>
<p class="my-3">Order #{{ $order->id }} · Total ৳{{ number_format($order->total) }} (including ৳{{ number_format($order->delivery_charge) }} delivery) · Cash on Delivery</p>
<h2 class="font-bold mt-6 mb-2">Seller sub-orders</h2>
@foreach($order->subOrders as $s)<div class="bg-white rounded shadow p-4 mb-2">{{ $s->vendor->shop_name }} — ৳{{ number_format($s->subtotal) }}</div>@endforeach
<a href="{{ route('home') }}" class="text-blue-700">Continue shopping</a>@endsection
