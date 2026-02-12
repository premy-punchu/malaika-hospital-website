@extends('layouts.app')
@section('content')
<div class="grid md:grid-cols-3 gap-6">
@foreach($cases as $case)
<div class="bg-white shadow rounded-xl overflow-hidden">
    <img src="{{ asset('storage/'.$case->featured_image) }}"
         class="h-48 w-full object-cover">

    <div class="p-4">
        <h3 class="font-bold text-lg">{{ $case->title }}</h3>
        <span class="text-sm text-gray-500">{{ ucfirst($case->status) }}</span>

        <div class="mt-4 flex justify-between">
            <a href="{{ route('case-studies.edit',$case) }}" class="text-blue-600">Edit</a>

            <form method="POST" action="{{ route('case-studies.destroy',$case) }}">
                @csrf @method('DELETE')
                <button class="text-red-600">Delete</button>
            </form>
        </div>
    </div>
</div>
@endforeach
</div>

@endsection