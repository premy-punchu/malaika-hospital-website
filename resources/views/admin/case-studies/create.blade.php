
@extends('layouts.app')
@section('content')
<form method="POST" action="{{route('case.study.store')}}" enctype="multipart/form-data" class="space-y-4">
@csrf

<input name="title" class="w-full border px-4 py-2 rounded" placeholder="Title">

<input type="file" name="featured_image">

<input type="file" name="gallery[]" multiple>

<input type="file" name="video" accept="video/mp4">

<textarea id="editor" name="content"
    class="w-full border rounded px-4 py-2">
    {{ old('content', $caseStudy->content ?? '') }}
</textarea>

<script>
ClassicEditor
    .create(document.querySelector('#editor'), {
        toolbar: [
            'heading','bold','italic','link','bulletedList',
            'numberedList','blockQuote','undo','redo'
        ]
    })
    .catch(error => console.error(error));
</script>


<select name="status" class="border px-4 py-2 rounded">
    <option value="draft">Draft</option>
    <option value="published">Published</option>
</select>
<div class="border-t pt-4 mt-6">
    <h3 class="font-semibold mb-2">SEO Settings</h3>

    <input name="meta_title"
        value="{{ old('meta_title', $caseStudy->meta_title ?? '') }}"
        placeholder="Meta Title"
        class="w-full border px-4 py-2 rounded mb-3">

    <textarea name="meta_description"
        placeholder="Meta Description"
        class="w-full border px-4 py-2 rounded"
        rows="3">{{ old('meta_description', $caseStudy->meta_description ?? '') }}</textarea>
</div>

<button class="bg-indigo-600 text-white px-6 py-2 rounded">
    Save Case Study
</button>
</form>


@endsection