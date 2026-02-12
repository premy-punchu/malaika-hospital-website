@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('services.create') }}" class="btn btn-primary mb-3">Add Service</a>

    @foreach($services as $service)
        <div class="card mb-3">
            <div class="card-body">
                <h4>{{ $service->title }}</h4>

                <a href="{{ route('services.show', $service->slug) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('services.edit', $service) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('services.destroy', $service) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Delete this service?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
