@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold mb-4">Payout Requests</h1>
@foreach($payouts as $p)<form method="POST" action="{{ route('admin.payouts.update',$p) }}" class="bg-white rounded shadow p-4 mb-3 flex flex-wrap gap-3 items-center">@csrf @method('PATCH')
<span class="font-semibold">{{ $p->vendor->shop_name }}</span><span class="text-sm">৳{{ number_format($p->amount) }} via {{ $p->method }} ({{ $p->account_number }})</span>
<select name="status" class="border rounded px-2 py-1">@foreach(['pending','approved','paid','rejected'] as $s)<option @selected($p->status===$s)>{{ $s }}</option>@endforeach</select>
<button class="bg-gray-900 text-white px-3 py-1 rounded">Save</button></form>@endforeach @endsection
