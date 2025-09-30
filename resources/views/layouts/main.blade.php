<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@3.0.0/fonts/remixicon.css"
      rel="stylesheet"
    />
    <link rel="shortcut icon" image="type/x" href="frontend/assets/logo.svg">
    @yield('link')

    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
    <title>@yield('title', 'The Airline of Indonesia - Garuda')</title>
  </head>
  <body>
    <div class="showbox" id="loadingScreen">
        <svg xmlns="http://www.w3.org/2000/svg" width="58" height="40" viewBox="0 0 34 16" fill="none" class="garuda-icon"><path d="M13.5699 9.54618C11.0876 8.23882 9.01904 8.13506 8.0468 8.13506H4.6957L4.50952 7.80304H8.46052C8.72944 7.80304 12.0185 7.76153 13.9423 8.28033C16.3625 8.92363 18.0174 10.1895 18.3484 10.4178C18.6587 10.6253 23.0854 13.7795 23.0854 13.7795C23.0854 13.7795 22.3407 14.5474 21.6167 14.5474C20.9341 14.5474 20.1894 14.0078 20.1894 14.0078C20.1894 14.0078 17.8312 12.3062 17.4796 12.0571C17.1072 11.8081 15.2455 10.4178 13.5699 9.54618Z" fill="#008193"></path><path d="M13.3837 12.0364C15.0593 13.1362 16.0315 13.9455 16.3418 14.1738C16.6728 14.4021 18.1415 15.4604 18.1415 15.4604C18.1415 15.4604 18.8241 15.9999 19.6516 15.9999C20.2928 15.9999 21.0582 15.2529 21.0582 15.2529C21.0582 15.2529 17.5209 12.7419 17.2106 12.5344C16.9003 12.3061 15.7626 11.4138 13.632 10.8535C11.8737 10.397 9.35 10.397 9.18452 10.397H5.95752L6.1437 10.729H8.75011C9.18451 10.7498 11.6461 10.8535 13.3837 12.0364Z" fill="#008193"></path><path d="M13.9216 6.93137C16.073 8.09346 18.1829 9.69135 18.576 9.96112C18.969 10.2516 22.196 12.5551 22.196 12.5551C22.196 12.5551 22.9407 13.0739 23.644 13.0739C24.3473 13.0739 25.092 12.3268 25.092 12.3268C25.092 12.3268 19.9412 8.61226 19.4861 8.28023C19.0311 7.9482 17.1693 6.43332 14.1906 5.72776C11.8531 5.14671 7.9848 5.20897 7.71589 5.20897H2.99951L3.18568 5.541H7.30217C8.15029 5.541 11.4393 5.5825 13.9216 6.93137Z" fill="#008193"></path><path d="M32.5802 6.86937C31.939 6.76561 31.1115 6.70335 31.1115 6.70335L29.9738 7.03538L29.3119 6.49584C29.3119 6.49584 30.6771 6.59959 31.0495 6.66185C31.3804 6.66185 31.277 6.49584 31.1115 6.16381C30.946 5.83178 30.5737 5.83178 30.5737 5.83178H27.1398C27.1398 5.83178 26.5399 5.83178 25.8366 5.66576C25.1126 5.49975 24.8437 4.98096 24.8437 4.98096C24.5748 5.60351 25.6505 6.35057 25.6505 6.35057L29.0429 8.77853C29.4773 9.0483 29.8497 8.84078 29.8497 8.84078C29.8497 8.84078 30.7185 8.405 31.1943 8.28049C31.6287 8.17673 32.9939 8.11447 33.1387 8.17673C33.5111 8.23898 33.9662 8.61251 33.9662 8.61251C34.1937 7.09764 33.2215 6.99388 32.5802 6.86937Z" fill="#002F5F"></path><path d="M14.6042 1.82655C16.9624 2.86414 20.3342 5.39585 20.8307 5.74863C21.3271 6.10141 26.1883 9.60846 26.1883 9.60846C26.1883 9.60846 26.9537 10.148 27.657 10.148C28.3603 10.148 29.0636 9.42169 29.0636 9.42169C29.0636 9.42169 22.1959 4.48278 21.6995 4.12999C21.203 3.77722 18.9276 1.8473 14.687 0.726707C11.7909 -0.0411085 6.80565 0.000395037 6.22645 0.000395037H0L0.206859 0.332423H5.89547C7.34348 0.332423 11.4807 0.456934 14.6042 1.82655Z" fill="#002F5F"></path><path d="M14.2318 4.37922C11.6875 3.11336 8.54321 2.94735 6.72285 2.94735H1.69619L1.51001 2.61532H6.99176C7.57097 2.61532 11.7288 2.57382 14.4594 3.19637C17.6243 3.92268 20.3342 5.99786 20.6238 6.18462C20.8927 6.37139 27.1191 10.8538 27.1191 10.8538C27.1191 10.8538 26.4158 11.5801 25.6504 11.5801C24.9471 11.5801 24.1817 11.0405 24.1817 11.0405C24.1817 11.0405 20.1273 8.13529 19.7343 7.84476C19.3205 7.57499 16.6107 5.56207 14.2318 4.37922Z" fill="#002F5F"></path></svg>
        <div class="loader">
          <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10"/>
          </svg>
        </div>
    </div>
    <nav class="navbar">
      <div class="navSection">
        <div class="nav-mobile">
          <i class="ri-menu-line"></i>
          <p></p>
        </div>
        <div class="nav__logo">
          <div class="nav_action">
            <a href="#">Perjalanan</a>
            <span><i class="ri-arrow-down-s-line"></i></span>
          </div>
          <div class="nav_action">
            <a href="#">Destinasi</a>
            <span><i class="ri-arrow-down-s-line"></i></span>
          </div>
          <div class="nav_action">
            <a href="#">Penawaran</a>
            <span><i class="ri-arrow-down-s-line"></i></span>
          </div>
          <div class="nav_action">
            <span><i class="ri-global-line"></i></span>
            <a href="#">ID</a>
          </div>
        </div>
        <ul class="nav__links">
          <li class="link">TicketShop</li>
          <li class="link">TicketMiles</li>
          <form method="POST" class="loginForm" action="{{ route('logout') }}">
            @csrf
            <span><i class="ri-user-line"></i></span>
            @auth
                <button type="submit">Hai, {{ Auth::user()->name }}</button>
            @else
                <button type="submit">Daftar atau Masuk</button>
            @endauth
        </form>
        </ul>
      </div>
    </nav>
    @yield('content')
    <footer class="footer">
      <div class="containers" data-aos="fade-up" data-aos-duration="500">
          <div class="footer-grid">
              <div class="footer-section">
                  <h4>Ticket Indonesia</h4>
                  <ul>
                      <li><a href="#">Tentang Ticket Indonesia</a></li>
                      <li><a href="#">Procurement Online</a></li>
                      <li><a href="#">Investor Relations</a></li>
                      <li><a href="#">PPID Ticket Indonesia</a></li>
                      <li><a href="#">Pasca Homologasi</a></li>
                      <li><a href="#">Mitra Ticket Indonesia</a></li>
                  </ul>
              </div>
              <div class="footer-section">
                  <h4>Bantuan</h4>
                  <ul>
                      <li><a href="#">FAQ</a></li>
                      <li><a href="#">Hubungi Kami</a></li>
                      <li><a href="#">Customer Support</a></li>
                  </ul>
              </div>
              <div class="footer-section">
                  <h4>Ikuti Kami</h4>
                  <div class="social-icons">
                      <a href="https://www.instagram.com/garuda.indonesia"><i class="ri-instagram-line"></i></a>
                      <a href="https://www.facebook.com/garudaindonesia"><i class="ri-facebook-circle-fill"></i></a>
                      <a href="https://x.com/IndonesiaGaruda"><i class="ri-twitter-fill"></i></a>
                      <a href="https://www.youtube.com/user/GarudaIndonesia1949"><i class="ri-youtube-fill"></i></a>
                      <a href="https://www.linkedin.com/company/garuda-indonesia/"><i class="ri-linkedin-box-fill"></i></a>
                      <a href="https://www.tiktok.com/@garuda.indonesia"><i class="ri-tiktok-fill"></i></a>
                  </div>
              </div>
              <div class="footer-section">
                  <h4>Unduh Aplikasi</h4>
                  <div class="app-links">
                      <a href="https://play.google.com/store/apps/details?id=com.ursabyte.garudaindonesiaairlines&hl=en&pli=1"><img src="https://www.garuda-indonesia.com/assets/badge-google-play-89c9818b.png" alt=""></a>
                      <a href="#"><img src="https://apps.apple.com/id/app/garuda-indonesia-mobile/id961859722?at=&ct=&ign-mpt=uo%3D6.png" alt=""></a>
                  </div>
              </div>
          </div>
      </div>
      <div class="footer-bottom">
          <p>Copyright &copy; 2025 PT Ticket Indonesia (Persero) Tbk. All Rights Reserved</p>
          <ul>
              <li><a href="#">Syarat & Ketentuan</a></li>
              <li><a href="#">Peta Situs</a></li>
          </ul>
      </div>
  </footer>
</body>
<script>
    document.addEventListener("DOMContentLoaded", function () {
      document.getElementById("loadingScreen").classList.add("hide");
  });
</script>
</html>