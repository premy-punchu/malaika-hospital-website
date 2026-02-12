@extends('main')
<title>Our Departments</title>
@section('content')

<section class="cs_page_heading cs_center cs_bg_filed" data-src="{{asset('assets/img/favicons.png')}}" style="background-image: url(&quot;{{asset('assets/img/page_heading_bg.jpg')}}&quot;);">
    <div class="container">
      <div class="cs_page_heading_in">
        <h1 class="cs_page_heading_title cs_fs_48 text-warning">Departments within</h1>
        <ol class="breadcrumb cs_fs_20 cs_white_color cs_heading_font">
            <p>
                
            </p>
        </ol>
      </div>
    </div>
</section>



<section class="cs_department cs_style_1">
  <div class="cs_height_120 cs_height_lg_80"></div>
  <div class="container">
    <div class="cs_section_heading cs_style_1 cs_text_center">
      <p class="cs_section_subtitle cs_accent_color cs_fs_18 cs_semibold cs_heading_font">Our Department</p>
      <h2 class="cs_section_title cs_fs_48 mb-0">experienced in Multiple medical <br> practices for <span class="cs_accent_color">your Health</span></h2>
    </div>
    <div class="cs_height_50 cs_height_lg_40"></div>
    <div class="row cs_row_gap_30 cs_gap_y_30">
        @foreach($departments as $department)
      <div class="col-xl-4 col-md-6">
        <a href="#" class="cs_iconbox cs_style_1 cs_radius_10 position-relative w-100">
          <div class="cs_iconbox_header">
            <div class="cs_iconbox_icon cs_center">
              <img src="{{asset('assets/img/icons/department_icon_1.svg')}}" alt="Icon">
            </div>
            <h3 class="cs_iconbox_title cs_fs_32 cs_bold mb-0">{{ $department->name }}</h3>
          </div>
          <div class="cs_height_30 cs_height_lg_30"></div>
          <p class="cs_iconbox_subtitle cs_fs_18 cs_heading_color mb-0">
            {{ $department->description }}
          </p>
          <div class="cs_iconbox_shape position-absolute"></div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>

<div class="cs_height_120 cs_height_lg_80"></div>
@endsection