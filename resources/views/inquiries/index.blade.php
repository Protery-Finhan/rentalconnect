@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-6">Inquiries</h1>
<div class="space-y-4">
@forelse($inquiries as $inquiry)
<div class="bg-white p-5 rounded shadow">
<h2 class="font-bold">{{ $inquiry->property->title }}</h2>
<p class="text-gray-600">From: {{ $inquiry->tenant->full_name }}</p>
<p class="mt-3 whitespace-pre-line">{{ $inquiry->message }}</p>
<p class="mt-2">Status: <strong>{{ ucfirst($inquiry->status) }}</strong></p>
@if(auth()->id() === $inquiry->property->user_id)
<form method="POST" action="{{ route('inquiries.update',$inquiry) }}" class="mt-3">
@csrf @method('PATCH')
<select name="status" class="border rounded p-2">
@foreach(['new','contacted','closed'] as $status)
<option value="{{ $status }}" @selected($inquiry->status===$status)>{{ ucfirst($status) }}</option>
@endforeach
</select>
<button class="bg-black text-white px-3 py-2 rounded">Update</button>
</form>
@endif
</div>
@empty
<p>No inquiries yet.</p>
@endforelse
</div>
<div class="mt-6">{{ $inquiries->links() }}</div>
@endsection
