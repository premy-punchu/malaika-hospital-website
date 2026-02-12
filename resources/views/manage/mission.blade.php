@extends('main')
<title>Mission & Goals</title>
@section('content')

<section class="cs_page_heading cs_center cs_bg_filed" data-src="{{asset('assets/img/favicons.png')}}" style="background-image: url(&quot;{{asset('assets/img/page_heading_bg.jpg')}}&quot;);">
    <div class="container">
      <div class="cs_page_heading_in">
        <h1 class="cs_page_heading_title cs_fs_48 text-warning">Mission & Goals</h1>
        <ol class="breadcrumb cs_fs_20 cs_white_color cs_heading_font">
            <p>
                Hear out from our head of the Hospiatl, The Welcoming
            </p>
        </ol>
      </div>
    </div>
</section>

<div class="cs_height_120 cs_height_lg_80"></div>

<div class="conatiner-fluid">
    <div class="row">
        <div class="col-md-6 my-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-warning">
                        Our Mission
                    </h3>
                </div>
                <div class="card-body">
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur dolore necessitatibus neque dolorem saepe repellendus, iste nobis, architecto animi minima facilis dignissimos quisquam sit velit eum, sed ullam? Impedit, delectus.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 my-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-warning">
                        Our Goals
                    </h3>
                </div>
                <div class="card-body">
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Rerum neque magnam itaque, reiciendis animi quasi incidunt adipisci totam iste harum! Ipsa quam in, ratione animi laborum explicabo aliquid sequi ducimus?
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="cs_height_120 cs_height_lg_80"></div>
@include('its.image')
@endsection