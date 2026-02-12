@extends('main')
<title>Working Process</title>
@section('content')

<section class="cs_page_heading cs_center cs_bg_filed" data-src="{{asset('assets/img/favicons.png')}}" style="background-image: url(&quot;{{asset('assets/img/page_heading_bg.jpg')}}&quot;);">
    <div class="container">
      <div class="cs_page_heading_in">
        <h1 class="cs_page_heading_title cs_fs_48 text-warning">Working Process</h1>
        <ol class="breadcrumb cs_fs_20 cs_white_color cs_heading_font">
            <p>
                The Flow that Patients follows in general From Consulation to the End of the Tretment
            </p>
        </ol>
      </div>
    </div>
</section>

<section>
  <div class="cs_height_120 cs_height_lg_80"></div>
  <div class="container">
    <div class="cs_section_heading cs_style_1 cs_text_center">
      <p class="cs_section_subtitle cs_accent_color cs_fs_18 cs_semibold cs_heading_font">Work Process</p>
      <h2 class="cs_section_title cs_fs_48 mb-0 text-warning">How Work Process Our <br>Medical</h2>
    </div>
    <div class="cs_height_50 cs_height_lg_40"></div>
    <div class="cs_working_process_grid cs_style_1">

      <div class="cs_process_item cs_center">
        <div class="cs_process_iten_inner cs_center">
          <h3 class="cs_process_title cs_fs_24 mb-0">Visit Our Facilities</h3>
        </div>
      </div>
      <div class="cs_process_item cs_center">
        <div class="cs_process_iten_inner cs_center">
          <h3 class="cs_process_title cs_fs_24 mb-0">Follow Up Care</h3>
        </div>
      </div>
     <div class="cs_process_item cs_center">
        <div class="cs_process_iten_inner cs_center">
          <h3 class="cs_process_title cs_fs_24 mb-0">Meet with Our Doctors</h3>
        </div>
      </div>
      <div class="cs_process_item cs_center">
        <div class="cs_process_iten_inner cs_center">
          <h3 class="cs_process_title cs_fs_24 mb-0">Insurance &amp; Bills</h3>
        </div>
      </div>
     <div class="cs_process_item cs_center">
        <div class="cs_process_iten_inner cs_center">
          <h3 class="cs_process_title cs_fs_24 mb-0">End of Treatement</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="cs_height_120 cs_height_lg_80"></div>
</section>
<br>
@include('its.image')
@endsection