@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('workers.store') }}">
    @csrf

    <select name="department_id" class="form-control mb-2">
        <option value="">Select Department</option>
        @foreach($departments as $department)
            <option value="{{ $department->id }}">{{ $department->name }}</option>
        @endforeach
    </select>

    <input name="name" class="form-control mb-2" placeholder="Worker Name">
    <input name="position" class="form-control mb-2" placeholder="Position">
    <input name="email" class="form-control mb-2" placeholder="Email">

    <button class="btn btn-success">Save</button>
</form>


@endsection
