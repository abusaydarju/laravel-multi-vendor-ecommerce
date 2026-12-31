@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold mb-4">Cash on Delivery Checkout</h1>
<div class="grid md:grid-cols-2 gap-6"><form method="POST" action="{{ route('checkout.store') }}" class="bg-white rounded shadow p-5 space-y-3">@csrf
<input name="customer_name" required placeholder="Full name" class="w-full border rounded px-3 py-2">
<input name="customer_phone" required placeholder="Phone" class="w-full border rounded px-3 py-2">
<textarea name="customer_address" required placeholder="Full address" class="w-full border rounded px-3 py-2"></textarea>
<select name="delivery_zone" class="w-full border rounded px-3 py-2">
<option value="dhaka">Inside Dhaka — ৳{{ $charges['dhaka'] }}</option>
<option value="outside_dhaka">Outside Dhaka — ৳{{ $charges['outside_dhaka'] }}</option></select>
<button class="bg-green-700 text-white px-5 py-2 rounded w-full">Place COD Order</button></form>
<div class="bg-white rounded shadow p-5"><h2 class="font-bold mb-3">Order summary</h2>
@foreach($lines as $l)<p class="flex justify-between"><span>{{ $l['product']->name }} × {{ $l['quantity'] }}</span><span>৳{{ number_format($l['line_total']) }}</span></p>@endforeach
<p class="font-bold border-t mt-3 pt-3 flex justify-between"><span>Subtotal</span><span>৳{{ number_format($subtotal) }}</span></p>
<p class="text-sm text-gray-500">Delivery charge added by zone. Pay cash when you receive the product.</p></div></div>@endsection
