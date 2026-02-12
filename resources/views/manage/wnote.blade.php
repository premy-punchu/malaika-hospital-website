@extends('main')
<title>Welcome Note</title>
@section('content')
<section class="cs_page_heading cs_center cs_bg_filed" data-src="{{asset('assets/img/favicons.png')}}" style="background-image: url(&quot;{{asset('assets/img/page_heading_bg.jpg')}}&quot;);">
    <div class="container">
      <div class="cs_page_heading_in">
        <h1 class="cs_page_heading_title cs_fs_48 text-warning">Welcome Note</h1>
        <ol class="breadcrumb cs_fs_20 cs_white_color cs_heading_font">
            <p>
                Hear out from our head of the Hospiatl, The Welcoming
            </p>
        </ol>
      </div>
    </div>
</section>

<section>
    <div class="cs_height_120 cs_height_lg_80"></div>
    <div class="container">
      <div class="cs_team_details cs_heading_font">
        <div class="row cs_gap_y_40">
          <div class="col-lg-6">
            <div class="cs_section_heading cs_style_1">
              <p class="cs_section_subtitle cs_accent_color cs_fs_18 cs_semibold cs_heading_font">Mganga Mkuu
              </p>
              <h2 class="cs_section_title cs_fs_48 mb-0 text-warning">Dr. Hassan Mussa Hassan</h2>
            </div>
            <div class="cs_height_10 cs_height_lg_10"></div>
            <p class="cs_team_degree">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Sequi veritatis quidem ex tenetur officia quaerat est unde. Temporibus impedit itaque ex numquam delectus, pariatur distinctio? Aspernatur non odit saepe dignissimos.
            </p>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Totam sapiente consequuntur dolorum voluptatibus fugit non facilis reiciendis laborum, error illum vero atque velit aspernatur commodi, maiores modi quod suscipit debitis.
            </p>
           
            <ul class="cs_team_contact_list cs_fs_20 cs_heading_color cs_mp0">
              <li><a href="mailto:jsmalaikahospital@gmail.com">Email Me</a></li>
              <li><a href="tel:+255764927127">+255764927127</a></li>
            </ul>
            <div class="cs_social_btns cs_style_1">
              <a href="#" class="cs_center cs_radius_50">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
              <a href="#" class="cs_center cs_radius_50">
                <i class="fa-brands fa-x-twitter"></i>
              </a>
              <a href="#" class="cs_center cs_radius_50">
                <i class="fa-brands fa-linkedin-in"></i>
              </a>
              <a href="#" class="cs_center cs_radius_50">
                <i class="fa-brands fa-dribbble"></i>
              </a>
            </div>
            <p class="cs_team_info cs_fs_18 mb-0">Adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud.</p>
            <div class="cs_height_60 cs_height_lg_50"></div>
            <h3 class="cs_contact_heading cs_fs_42 cs_semibold">Contact with me</h3>
            <form class="cs_reply_form cs_type_1 row cs_gap_y_24 cs_heading_font" id="contact">
              <div class="col-md-6">
                <input type="text" name="name" placeholder="Your full name" class="cs_form_field" required>
              </div>
              <div class="col-md-6">
                <input type="email" name="email" placeholder="Enter email address" class="cs_form_field" required>
              </div>
              <div class="col-md-12">
                <textarea name="message" rows="4" placeholder="Write your message" class="cs_form_field" required></textarea>
              </div>
              <div class="col-md-12">
                <button type="submit" class="cs_btn cs_style_1 cs_accent_bg cs_fs_18 cs_semibold cs_radius_100"><span class="cs_btn_text">Send Message</span></button>
              </div>
            </form>
          </div>
          <div class="col-lg-6">
            <div class="cs_team_thumbnail">
              <img src="{{asset('assets/img/doctorhassan.png')}}" alt="malaika hospiatl">
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="cs_height_120 cs_height_lg_80"></div>
  </section>
  @include('its.image')
@endsection