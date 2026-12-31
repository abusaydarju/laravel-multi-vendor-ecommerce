@extends('layouts.app')@section('content')<h1 class="text-2xl font-bold mb-4">Vendors</h1>
@foreach($vendors as $v)<form method="POST" action="{{ route('admin.vendors.update',$v) }}" class="bg-white rounded shadow p-4 mb-3 flex flex-wrap gap-3 items-center">@csrf @method('PATCH')
<span class="font-semibold">{{ $v->shop_name }}</span><span class="text-sm">{{ $v->user->email }} · {{ $v->phone }}</span>
<select name="status" class="border rounded px-2 py-1">@foreach(['pending','approved','rejected'] as $s)<option @selected($v->status===$s)>{{ $s }}</option>@endforeach</select>
<label class="text-sm">Commission % <input name="commission_rate" type="number" step="0.01" value="{{ $v->commission_rate }}" class="border rounded px-2 py-1 w-24"></label>
<button class="bg-gray-900 text-white px-3 py-1 rounded">Save</button></form>@endforeach @endsection
