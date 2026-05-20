@extends('admin.layout')

@section('content')
<div class="bg-white p-10 rounded shadow text-center">
    <h2 class="text-2xl font-bold mb-4">You are logged out</h2>
    <p class="text-gray-500">This is only UI (no authentication yet)</p>

    <a href="{{ route('admin.dashboard') }}"
       class="inline-block mt-6 px-6 py-2 bg-gray-900 text-white rounded">
        Go Back
    </a>
</div>
@endsection
