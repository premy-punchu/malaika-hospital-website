@extends('main')
@section('content')

<section class="cs_page_heading cs_center cs_bg_filed" data-src="{{asset('assets/img/favicons.png')}}" style="background-image: url(&quot;{{asset('assets/img/page_heading_bg.jpg')}}&quot;);">
    <div class="container">
      <div class="cs_page_heading_in">
        <h1 class="cs_page_heading_title cs_fs_48 text-warning">Our Services</h1>
        <ol class="breadcrumb cs_fs_20 cs_white_color cs_heading_font">
            <p>
                The Hospital Offers or provide some of the services Below
            </p>
        </ol>
      </div>
    </div>
</section>

<div class="cs_height_120 cs_height_lg_80"></div>


    <div class="container">
      <div class="cs_section_heading cs_style_1 cs_type_1">
        <div class="cs_section_heading_left">
          <h2 class="cs_section_title cs_accent_color mb-0">We offer more than Services &amp; all medical solutions</h2>
        </div>
      </div>
      <div class="cs_height_100 cs_height_lg_40"></div>
      <div class="row cs_gap_y_30">
        @foreach($services as $service)
        <div class="col-lg-4">
          <div class="cs_iconbox cs_style_8 cs_white_bg">
            <div class="cs_iconbox_icon cs_center cs_radius_50">
            @if($service->image)
              <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->title }}">
              @endif
            </div>
            <h3 class="cs_iconbox_title cs_fs_32 cs_semibold">
              <a href="{{ route('our.services.show', $service->slug) }}">{{ $service->title }}</a>
            </h3>
            <p class="cs_iconbox_subtitle">
                {{ $service->description }}
            </p>
            <a href="{{ route('our.services.show', $service->slug) }}" class="cs_text_btn cs_fs_18 cs_semibold cs_heading_color">
              <span>Get Services</span>
              <div class="cs_text_btn_icon cs_center">
                <span><i class="fa-solid fa-arrow-right-long"></i></span>
                <span><i class="fa-solid fa-arrow-right-long"></i></span>
              </div>
            </a>
          </div>
        </div>
        @endforeach
      </div>
      <div class="cs_height_120 cs_height_lg_80"></div>
      <div class="text-warning text-center item-center">
        {{ $services->links() }}
      </div>
    </div>
<div class="cs_height_120 cs_height_lg_80"></div>
@include('its.image')
@endsection