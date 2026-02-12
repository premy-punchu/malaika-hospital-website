<h2>{{ $department->name }}</h2>
<p>{{ $department->description }}</p>

<h4>Department Images</h4>
<div class="row">
@foreach($department->images as $img)
    <div class="col-md-3 mb-2">
        <img src="{{ asset('storage/'.$img->image) }}" class="img-fluid">
    </div>
@endforeach
</div>

<hr>

<h4>Workers</h4>
<ul>
@foreach($department->workers as $worker)
    <li>{{ $worker->name }} - {{ $worker->position }}</li>
@endforeach
</ul>

<hr>

<h4>Add Worker</h4>
<form method="POST" action="{{ route('workers.store') }}">
    @csrf
    <input type="hidden" name="department_id" value="{{ $department->id }}">
    <input name="name" placeholder="Name">
    <input name="position" placeholder="Position">
    <button>Add</button>
</form>
