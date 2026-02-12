@extends('main')
@section('content')

@if($service->image)
    
<section class="cs_page_heading cs_center cs_bg_filed"  style="background-image: url(&quot;{{ asset('storage/'.$service->image) }}&quot;);">
    <div class="container">
      <div class="cs_page_heading_in">
        <h1 class="cs_page_heading_title cs_fs_48 text-warning">{{ $service->title }}</h1>
        <ol class="breadcrumb cs_fs_20 cs_white_color cs_heading_font">
            <p>
                More Details about {{ $service->title }}
            </p>
        </ol>
      </div>
    </div>
</section>
@endif
<div class="cs_height_120 cs_height_lg_80"></div>

@include('its.image')
@endsection