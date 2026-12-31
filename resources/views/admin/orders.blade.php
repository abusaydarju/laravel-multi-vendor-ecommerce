@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold mb-4">Orders</h1>
@foreach($orders as $o)<form method="POST" action="{{ route('admin.orders.update',$o) }}" class="bg-white rounded shadow p-4 mb-3 flex flex-wrap gap-3 items-center">@csrf @method('PATCH')
<span class="font-semibold">#{{ $o->id }} {{ $o->customer_name }}</span><span class="text-sm">৳{{ number_format($o->total) }} · {{ $o->subOrders->count() }} sub-order(s): {{ $o->subOrders->map(fn($s)=>$s->vendor->shop_name)->join(', ') }}</span>
<select name="status" class="border rounded px-2 py-1">@foreach(['pending','confirmed','delivered','cancelled'] as $s)<option @selected($o->status===$s)>{{ $s }}</option>@endforeach</select>
<button class="bg-gray-900 text-white px-3 py-1 rounded">Save</button></form>@endforeach @endsection
