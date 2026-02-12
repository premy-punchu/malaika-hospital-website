@extends('main')
<title>Background & History</title>
@section('content')

<section class="cs_page_heading cs_center cs_bg_filed" data-src="{{asset('assets/img/favicons.png')}}" style="background-image: url(&quot;{{asset('assets/img/page_heading_bg.jpg')}}&quot;);">
    <div class="container">
      <div class="cs_page_heading_in">
        <h1 class="cs_page_heading_title cs_fs_48 text-warning">Background & History</h1>
        <ol class="breadcrumb cs_fs_20 cs_white_color cs_heading_font">
        </ol>
      </div>
    </div>
</section>

<div class="cs_height_120 cs_height_lg_80"></div>

<div class="container">
    <div class="row">
        <div class="card text-left">
            <div class="card-header">
                <h3 class="text-center text-warning">
                   Our Background
                </h3>
            </div>
          <div class="card-body">
            <p class="card-text">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur incidunt qui voluptate voluptatum, id reprehenderit? Quis quia nam nostrum commodi quaerat facilis quisquam quos, est harum, eius consequatur dolorum perspiciatis.
                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Eos saepe voluptas suscipit odit vitae quae tenetur aliquid reiciendis eum doloremque eligendi, quas quos autem dolore minus iure! Ex, dolor mollitia.
            </p>
            <br>
            <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Debitis cum velit enim iure, tempora maxime ad? Deleniti ipsum sunt dolor similique aspernatur consequuntur vitae, at alias consequatur, fugiat, eaque autem?
                Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sit magni harum vel, laboriosam a, expedita saepe nam fuga est explicabo facilis, eaque velit labore voluptatibus veniam nesciunt fugiat at maxime!
            </p>
          </div>
        </div>
    </div>
</div>
<div class="cs_height_120 cs_height_lg_80"></div>

<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center text-warning">
                        Our History
                    </h3>
                </div>
                <div class="card-body">
                    <p>
                        Lorem ipsum dolor sit amet consectetur, adipisicing elit. Possimus dignissimos beatae laborum tempora temporibus placeat aspernatur, quis recusandae dicta esse repellendus odio veritatis facere fugit illum architecto praesentium, doloremque blanditiis?
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="cs_height_120 cs_height_lg_80"></div>
@include('its.image')
@endsection