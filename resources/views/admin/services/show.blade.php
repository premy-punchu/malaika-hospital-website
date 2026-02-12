@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $service->title }}</h2>

    @if($service->image)
        <img src="{{ asset('storage/'.$service->image) }}" class="img-fluid mb-3">
    @endif

    <p>{!! nl2br(e($service->description)) !!}</p>
</div>
@endsection
