@extends('layouts.app')
@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ isset($doctor) ? route('update.doctor',$doctor) : route('store.doctor') }}"
      class="space-y-4 bg-white p-6 rounded-xl shadow">

    @csrf
    @isset($doctor) @method('PUT') @endisset

    <input name="name" placeholder="Doctor Name"
           value="{{ old('name',$doctor->name ?? '') }}"
           class="w-full border rounded px-4 py-2">

    <input name="specialization" placeholder="Specialization"
           value="{{ old('specialization',$doctor->specialization ?? '') }}"
           class="w-full border rounded px-4 py-2">

    <input type="file" name="image"
           class="w-full border rounded px-4 py-2">

    <textarea name="bio" placeholder="Bio"
              class="w-full border rounded px-4 py-2">{{ old('bio',$doctor->bio ?? '') }}</textarea>

    <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
        Save Doctor
    </button>
</form>


<br><br><br><br><br>
<hr>
@if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

@endsection