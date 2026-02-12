@extends('layouts.app')

@section('content')
<div class="container">
    <form action="{{ route('services.update', $service) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $service->title }}" class="form-control mb-2">

        <textarea name="description" class="form-control mb-2">{{ $service->description }}</textarea>

        <input type="file" name="image" class="form-control mb-2">

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
