@extends('main')
<title>{{ $case->title }}</title>
@section('content')

{{-- ================= HERO / PAGE HEADER ================= --}}
<section
  class="cs_page_heading cs_center cs_bg_filed"
  style="background-image:url('{{ asset('storage/'.$case->featured_image) }}')"
>
  <div class="container">
    <div class="cs_page_heading_in">
      <h1 class="cs_page_heading_title cs_fs_48 cs_white_color">
        {{ $case->title }}
      </h1>
    </div>
  </div>
</section>

<div class="cs_height_120 cs_height_lg_80"></div>

{{-- ================= MAIN CONTENT ================= --}}
<div class="container">
  <div class="row cs_row_gap_40 cs_gap_y_50">

    {{-- ========= CASE CONTENT ========= --}}
    <div class="col-lg-8">
      <article class="cs_casestudy_details cs_heading_font">

        {{-- Video (Optional) --}}
        @if($case->video)
          <div class="cs_radius_15 mb-6 overflow-hidden">
            <video controls class="w-100 rounded-xl">
              <source src="{{ asset('storage/'.$case->video) }}" type="video/mp4">
            </video>
          </div>
        @endif

        {{-- Content --}}
        <h3 class="mb-4">{{ $case->title }}</h3>
        <div class="cs_content">
          {!! $case->content !!}
        </div>

        {{-- ================= GALLERY ================= --}}
        @if($case->images->count())
          <div class="cs_height_60"></div>

          <div class="cs_gallery_list row cs_row_gap_30 cs_gap_y_30">

            {{-- Featured Image --}}
            <div class="col-lg-5">
              <div class="cs_card cs_style_7">
                <a href="{{ asset('storage/'.$case->featured_image) }}" class="cs_gallery_item">
                  <img src="{{ asset('storage/'.$case->featured_image) }}" alt="{{ $case->title }}">
                </a>
                <div class="cs_card_info">
                  <a href="{{ asset('storage/'.$case->featured_image) }}"
                     class="cs_card_btn cs_center cs_white_bg cs_radius_50 cs_gallery_item">
                    <i class="fa-solid fa-arrow-right-long"></i>
                  </a>
                </div>
              </div>
            </div>

            {{-- Other Images --}}
            <div class="col-lg-7">
              <div class="row cs_row_gap_30 cs_gap_y_30">
                @foreach($case->images as $img)
                  <div class="col-md-6">
                    <div class="cs_card cs_style_7">
                      <a href="{{ asset('storage/'.$img->image) }}" class="cs_gallery_item">
                        <img src="{{ asset('storage/'.$img->image) }}"
                             alt="{{ $case->title }} case study image">
                      </a>
                      <div class="cs_card_info">
                        <h3 class="cs_card_title cs_fs_24 cs_white_color">
                          {{ $case->title }}
                        </h3>
                        <a href="{{ asset('storage/'.$img->image) }}"
                           class="cs_card_btn cs_center cs_white_bg cs_radius_50 cs_gallery_item">
                          <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>

          </div>
        @endif

      </article>
    </div>

    {{-- ========= SIDEBAR ========= --}}
    <aside class="col-lg-4">
      <div class="cs_sidebar cs_style_3 cs_heading_font">

        {{-- Case Info --}}
        <div class="cs_sidebar_widget cs_type_2 cs_white_bg">
          <h3 class="cs_widget_title cs_fs_24 cs_medium">{{ $case->title }}</h3>
          <hr>
          <ul class="cs_casestudy_list cs_mp0">
            <li>
              <span>Start Date:</span>
              <span>{{ $case->created_at->format('d M Y') }}</span>
            </li>
            <li>
              <span>Last Updated:</span>
              <span>{{ $case->updated_at->format('d M Y') }}</span>
            </li>
            <li>
              <span>Website:</span>
              <span>
                <a href="https://malaika.jspromo.org" target="_blank">
                  malaika.jspromo.org
                </a>
              </span>
            </li>
            <li>
              <span>Category:</span>
              <span>Case Study</span>
            </li>
          </ul>
        </div>

        {{-- Contact --}}
        <div class="cs_sidebar_widget cs_type_2 cs_white_bg">
          <h3 class="cs_widget_title cs_fs_24 cs_medium">Need Your Help?</h3>
          <hr>
          <ul class="cs_location_list cs_mp0">
            <li>
              <a href="tel:+255628026872">
                <i class="fa-solid fa-phone"></i> +255 628 026 872
              </a>
            </li>
            <li>
              <a href="mailto:jsmalaikahospital@gmail.com">
                <i class="fa-solid fa-envelope"></i> jsmalaikahospital@gmail.com
              </a>
            </li>
            <li>
              <i class="fa-solid fa-location-dot"></i>
              Songea, Tanzania<br>
              P.O Box 1130
            </li>
          </ul>
        </div>

      </div>
    </aside>

  </div>
</div>

<div class="cs_height_120 cs_height_lg_80"></div>

@endsection
