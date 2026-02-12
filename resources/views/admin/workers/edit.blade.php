@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('workers.update', $worker) }}">
    @csrf
    @method('PUT')

    <select name="department_id" class="form-control mb-2">
        @foreach($departments as $department)
            <option value="{{ $department->id }}"
                {{ $worker->department_id == $department->id ? 'selected' : '' }}>
                {{ $department->name }}
            </option>
        @endforeach
    </select>

    <input name="name" value="{{ $worker->name }}" class="form-control mb-2">
    <input name="position" value="{{ $worker->position }}" class="form-control mb-2">
    <input name="email" value="{{ $worker->email }}" class="form-control mb-2">

    <button class="btn btn-primary">Update</button>
</form>

@endsection
