@extends('main')
<title>Malaika Hospital | Case Studies</title>
@section('content')
<section class="cs_page_heading cs_center cs_bg_filed" >
    <div class="container">
      <div class="cs_page_heading_in">
        <h1 class="cs_page_heading_title cs_fs_48 cs_white_color text-warning">Case Studies</h1>
      </div>
    </div>
</section>

<div class="cs_height_120 cs_height_lg_80"></div>

<div class="container">
    <div class="row cs_row_gap_30 cs_gap_y_30">
      @foreach($cases as $case)
      <div class="col-lg-4 col-md-6">
        <div class="cs_card cs_style_1 cs_radius_10">
          <a href="{{ route('case.study.index.show', $case->slug) }}" class="cs_card_thumbnail cs_radius_10">
            <img src="{{ asset('storage/'.$case->featured_image) }}" alt="malaika hospital case study">
          </a>
          <div class="cs_card_bio">
      
            <h3 class="cs_card_title cs_fs_24 cs_bold"><a href="{{ route('case.study.index.show', $case->slug) }}">{{ $case->title }}</a>
            </h3>
            <a href="{{ route('case.study.index.show', $case->slug) }}" class="cs_card_btn">
              <span>Learn More</span>
              <div class="cs_card_btn_icon cs_center">
                <span><i class="fa-solid fa-arrow-right-long"></i></span>
                <span><i class="fa-solid fa-arrow-right-long"></i></span>
              </div>
            </a>
            <hr>
          </div>
        </div>
      </div>
      @endforeach
    </div>
</div>
<div class="cs_height_120 cs_height_lg_80"></div>
@endsection