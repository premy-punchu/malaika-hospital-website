@extends('layouts.app')
@section('content')
<a href="{{ route('workers.create') }}" class="btn btn-primary mb-3">Add Worker</a>

<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Position</th>
        <th>Department</th>
        <th>Actions</th>
    </tr>

@foreach($workers as $worker)
    <tr>
        <td>{{ $worker->name }}</td>
        <td>{{ $worker->position }}</td>
        <td>{{ $worker->department->name }}</td>
        <td>
            <a href="{{ route('workers.edit', $worker) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('workers.destroy', $worker) }}"
                  method="POST"
                  class="d-inline"
                  onsubmit="return confirm('Delete this worker?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
@endforeach
</table>

{{ $workers->links() }}

@endsection