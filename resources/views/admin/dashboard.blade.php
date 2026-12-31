@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>
<div class="grid md:grid-cols-4 gap-4">
@foreach(['Pending vendors'=>$pendingVendors,'Pending products'=>$pendingProducts,'Orders'=>$orders,'Pending payouts'=>$pendingPayouts] as $k=>$v)
<div class="bg-white rounded shadow p-5"><p class="text-3xl font-bold">{{ $v }}</p><p>{{ $k }}</p></div>@endforeach</div>
<p class="mt-6 flex gap-4"><a class="text-blue-700" href="{{ route('admin.vendors') }}">Vendors</a><a class="text-blue-700" href="{{ route('admin.products') }}">Products</a><a class="text-blue-700" href="{{ route('admin.orders') }}">Orders</a><a class="text-blue-700" href="{{ route('admin.payouts') }}">Payouts</a></p>@endsection
