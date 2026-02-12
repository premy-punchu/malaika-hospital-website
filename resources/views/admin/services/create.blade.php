@extends('layouts.app')

@section('content')
<div class="container">
    <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" class="form-control mb-2" placeholder="Service Title" required>

        <textarea name="description" class="form-control mb-2" rows="5" placeholder="Description"></textarea>

        <input type="file" name="image" class="form-control mb-2">

        <button class="btn btn-success">Save</button>
    </form>
</div>
@endsection
