@extends('layouts.app')

@section('content')
<a href="{{route('departments.create')}}">
    Create
</a>
<form method="POST" action="{{ route('departments.store') }}" enctype="multipart/form-data">
    @csrf

    <input name="name" class="form-control mb-2" placeholder="Department Name">
    <textarea name="description" class="form-control mb-2"></textarea>

    <input type="file" name="images[]" multiple class="form-control mb-2">

    <button class="btn btn-success">Save</button>
</form>


@endsection
