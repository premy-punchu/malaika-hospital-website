@extends('layouts.app')

@section('content')
<a href="{{route('departments.create')}}">
    Create
</a>
@foreach($departments as $department)
    <div class="card mb-3">
        <div class="card-body">
            <h4>{{ $department->name }}</h4>
            <a href="{{ route('departments.show', $department) }}">View Department</a>
        </div>
    </div>
@endforeach

{{ $departments->links() }}

@endsection
