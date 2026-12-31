@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold mb-4">My Products</h1>
@if($vendor->isApproved())<form method="POST" action="{{ route('vendor.products.store') }}" class="bg-white rounded shadow p-5 grid md:grid-cols-2 gap-3 mb-6">@csrf
<input name="name" required placeholder="Product name" class="border rounded px-3 py-2">
<select name="category_id" class="border rounded px-3 py-2">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
<input name="price" type="number" min="1" required placeholder="Price (BDT)" class="border rounded px-3 py-2">
<input name="stock" type="number" min="0" required placeholder="Stock" class="border rounded px-3 py-2">
<textarea name="description" placeholder="Description" class="border rounded px-3 py-2 md:col-span-2"></textarea>
<button class="bg-gray-900 text-white px-4 py-2 rounded">Submit for Approval</button></form>@endif
@foreach($products as $p)<div class="bg-white rounded shadow p-3 mb-2 flex justify-between"><span>{{ $p->name }} <small>({{ $p->category->name }})</small></span><span>৳{{ number_format($p->price) }} · {{ $p->status }}</span></div>@endforeach @endsection
