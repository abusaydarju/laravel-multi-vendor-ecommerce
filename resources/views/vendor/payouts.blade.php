@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold mb-2">Payouts</h1>
<p class="mb-4">Available balance: <b>৳{{ number_format($balance) }}</b> · Minimum ৳{{ config('shop.payout_minimum') }}</p>
<form method="POST" action="{{ route('vendor.payouts.store') }}" class="bg-white rounded shadow p-5 flex flex-wrap gap-3 mb-6">@csrf
<input name="amount" type="number" required placeholder="Amount" class="border rounded px-3 py-2">
<select name="method" class="border rounded px-3 py-2"><option value="bkash">bKash</option><option value="bank">Bank</option></select>
<input name="account_number" required placeholder="Account number" class="border rounded px-3 py-2">
<button class="bg-gray-900 text-white px-4 py-2 rounded">Request Payout</button></form>
@foreach($payouts as $p)<div class="bg-white rounded shadow p-3 mb-2">৳{{ number_format($p->amount) }} via {{ $p->method }} — {{ $p->status }}</div>@endforeach @endsection
