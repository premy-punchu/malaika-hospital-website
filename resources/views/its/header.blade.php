<header class="cs_site_header cs_style_1 cs_type_2 cs_heading_color cs_sticky_header cs_heading_font">

  {{-- ================= TOP NAV ================= --}}
  <div class="cs_top_header">
    <div class="container">
      <div class="cs_top_header_in">

        {{-- ===== NAVIGATION ===== --}}
        <nav class="cs_nav cs_fs_18 cs_semibold" aria-label="Main Navigation">
          <div class="cs_nav_list_wrap">
            <ul class="cs_nav_list">

              {{-- ===== HOME (MEGA MENU) ===== --}}
              <li class="menu-item-has-children cs_mega_menu">
                <a href="#">Home</a>

                <ul class="cs_mega_wrapper cs_with_thumb">
                  <li><a href="/">Home Page</a></li>
                  <li><a href="{{ route('welcome.note') }}">Welcome Note</a></li>
                  <li><a href="{{ route('about.us') }}">About Us</a></li>
                  <li><a href="{{ route('Our.Hitory') }}">Background & History</a></li>
                  <li><a href="{{ route('our.mission') }}">Mission & Goals</a></li>
                  <li><a href="#">Location</a></li>
                  <li><a href="{{ route('flow.us') }}">Our Flow</a></li>
                  <li><a href="#">Gallery & Collection</a></li>
                  <li><a href="{{ route('contact.us') }}">Contact Us</a></li>
                  <li><a href="#">Ask Me</a></li>
                </ul>

                <span class="cs_munu_dropdown_toggle"><span></span></span>
              </li>

              {{-- ===== CLINICS ===== --}}
              <li class="menu-item-has-children">
                <a href="#">Our Clinics</a>
                <ul>
                  <li><a href="{{ route('dental.clinic') }}">Dental Clinic</a></li>
                  <li><a href="{{ route('rch.clinic') }}">RCH Clinic</a></li>
                </ul>
                <span class="cs_munu_dropdown_toggle"><span></span></span>
              </li>

              <li><a href="{{ route('our.services') }}">Services</a></li>
              <li><a href="{{ route('our.department') }}">Departments</a></li>

              {{-- ===== STAFF ===== --}}
              <li class="menu-item-has-children">
                <a href="#">Directors & Staff</a>
                <ul>
                  <li><a href="#">Directors</a></li>
                  <li><a href="#">Staff</a></li>
                  <li><a href="{{ route('our.department') }}">Departments</a></li>
                  <li><a href="{{ route('case.study.index') }}">Case Studies</a></li>
                </ul>
                <span class="cs_munu_dropdown_toggle"><span></span></span>
              </li>

              {{-- ===== CASE STUDY ===== --}}
              <li class="menu-item-has-children">
                <a href="#">Case Study & Innovation</a>
                <ul>
                  <li><a href="#">FAQs</a></li>
                  <li><a href="{{ route('case.study.index') }}">Case Studies</a></li>
                  <li><a href="#">Innovations</a></li>
                </ul>
                <span class="cs_munu_dropdown_toggle"><span></span></span>
              </li>

              <li><a href="{{ route('blog.index.page') }}">Blog & News</a></li>

            </ul>
          </div>

          {{-- Mobile Toggle --}}
          <span class="cs_menu_toggle"><span></span></span>
        </nav>

        {{-- ===== CTA ===== --}}
        <div class="cs_header_btn_wrap_2">
          <a href="{{ route('contact.us') }}"
             class="cs_btn cs_style_1 cs_fs_18 cs_accent_bg_gradient">
            <span class="cs_btn_text">Appointment</span>
          </a>
        </div>

      </div>
    </div>
  </div>

  {{-- ================= MAIN HEADER ================= --}}
  <div class="cs_main_header">
    <div class="container">
      <div class="cs_main_header_in">

        {{-- LOGO --}}
        <div class="cs_main_header_left">
          <a class="cs_site_branding" href="{{ url('/') }}">
            <img src="{{ asset('assets/img/Banner-Logo.png') }}"
                 alt="Malaika Hospital Logo">
          </a>
        </div>

        {{-- CONTACT INFO --}}
        <div class="cs_main_header_right">
          <ul class="cs_hero_contact_list cs_mp_0 cs_fs_14 cs_medium">

            <li>
              <img src="{{ asset('assets/img/favicon.png') }}" alt="">
              <div>
                <a href="tel:+255764927127">+255 764 927 127</a><br>
                <a href="mailto:jsmalaikahospital@gmail.com">
                  jsmalaikahospital@gmail.com
                </a>
              </div>
            </li>

            <li>
              <img src="{{ asset('assets/img/icons/pin.svg') }}" alt="">
              <div>
                Shinyanga Street<br>
                Songea, Tanzania
              </div>
            </li>

          </ul>
        </div>

      </div>
    </div>
  </div>

</header>
