@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold">{{ $vendor->shop_name }}</h1>
<p>Status: <b>{{ ucfirst($vendor->status) }}</b> · Commission: {{ $vendor->commission_rate }}% · Available balance: <b>৳{{ number_format($balance) }}</b></p>
@if(!$vendor->isApproved())<p class="bg-yellow-100 border border-yellow-300 rounded p-3 my-4">Your shop is pending admin approval. Products can be added after approval.</p>@endif
<p class="my-4 flex gap-4"><a class="text-blue-700" href="{{ route('vendor.products') }}">My Products</a><a class="text-blue-700" href="{{ route('vendor.payouts') }}">Payouts</a></p>
<h2 class="font-bold mb-2">Recent sub-orders</h2>
@foreach($subOrders as $s)<div class="bg-white rounded shadow p-3 mb-2">Order #{{ $s->order_id }} — ৳{{ number_format($s->subtotal) }} · Commission ৳{{ number_format($s->commission_amount) }} · Earning ৳{{ number_format($s->vendor_earning) }} · {{ $s->order->status }}</div>@endforeach @endsection
