@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold mb-4">Products</h1>
@foreach($products as $p)<form method="POST" action="{{ route('admin.products.update',$p) }}" class="bg-white rounded shadow p-4 mb-3 flex flex-wrap gap-3 items-center">@csrf @method('PATCH')
<span class="font-semibold">{{ $p->name }}</span><span class="text-sm">{{ $p->vendor->shop_name }} · ৳{{ number_format($p->price) }}</span>
<select name="status" class="border rounded px-2 py-1">@foreach(['pending','approved','rejected'] as $s)<option @selected($p->status===$s)>{{ $s }}</option>@endforeach</select>
<button class="bg-gray-900 text-white px-3 py-1 rounded">Save</button></form>@endforeach @endsection
