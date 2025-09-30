@extends('layouts.main')

@section('link')
  <link rel="stylesheet" href="{{ asset ('frontend/css/styles.css') }}" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('content')
    <header id="randomImage">
      <div class="section__container">
        <div class="header__content">
          <div class="left-content">
            <p>Terbang Ke</p>
            <h1 id="randomTitle">Singapore</h1>
            <p>Bersama <span>Ticket Indonesia</span></p>
            <button class="search">Cari Penerbangan</button>
          </div>
          <div class="rightContent">
            <p id="randomPrice">Mulai dari IDR 3,650,000*</p>
            <a>Pesan Sekarang!</a>
          </div>
        </div>
        <div class="menu-select">
          <div class="menu active">
            <span><i class="ri-plane-line"></i></span>
            <p>Penerbangan</p>
          </div>
          <div class="menu">
            <span><i class="ri-arrow-up-double-line"></i></span>
            <p>Upgrade</p>
          </div>
          <div class="menu">
            <span><i class="ri-user-2-line"></i></span>
            <p>Additional Service</p>
          </div>
        </div>
        <div class="button-menu">
          <a href="#" class="button active">Ticket</a>
          <a href="#" class="button">Check-In</a>
          <a href="#" class="button">Perjalanan Saya</a>
          <a href="#" class="button">Info Penerbangan</a>
          <a href="#" class="button">Travel Voucher</a>
        </div>
        <form action="{{ route('flights.search') }}" method="GET" autocomplete="off" id="flightForm">
          @csrf
          <div class="radio-group">
            <label class="custom-radio">
              <input type="radio" name="trip" value="Sekali Jalan" checked>
              <span class="radio"></span>
              <label>Sekali Jalan</label>
            </label>
            <label class="custom-radio">
              <input type="radio" name="trip" value="Pergi Pulang">
              <span class="radio"></span>
              <label>Pergi Pulang</label>
            </label>
          </div>
          <div class="input-group">
            <div class="custom-input">
              <span><i class="ri-flight-takeoff-line"></i></span>
              <input id="dari" name="departure_airport_name" type="text" placeholder="Dari">
              <ul id="dropdown-dari" class="dropdown"></ul>
            </div>
            <div class="custom-input">
              <span><i class="ri-flight-land-line"></i></span>
              <input id="ke" name="arrival_airport_name" type="text" placeholder="Ke">
              <ul id="dropdown-ke" class="dropdown"></ul>
            </div>
            <div class="custom-input date">
              <span><i class="ri-calendar-2-line"></i></span>
              <input type="text" name="tanggal" id="date" placeholder="Pilih Tanggal" readonly>
              <div class="calendar">
                <div class="calendar-header">
                  <p id="prev-month">&#8249;</p>
                  <h2 class="month" id="month-year"></h2>
                  <p id="next-month">&#8250;</p>
                </div>
                <div class="days-header">
                  <div>Sen</div>
                  <div>Sel</div>
                  <div>Rab</div>
                  <div>Kam</div>
                  <div>Jum</div>
                  <div>Sab</div>
                  <div class="sunday">Min</div>
                </div>
                <div class="days-grid" id="days-grid"></div>
              </div>
            </div>
            <div class="custom-input passenger">
              <span><i class="ri-group-fill"></i></span>
              <input id="passenger" name="penumpang" type="text" placeholder="Pilih Class" readonly>
              <div class="container">
                <div class="section">
                  <h1>Pilih Jumlah Penumpang</h1>
                  <div class="row">
                    <div class="colom">
                      <h4>Dewasa</h4>
                      <p>Usia penumpang > 11 tahun</p>
                    </div>
                    <div class="counter">
                      <p class="decrement" data-target="adult">-</p>
                      <p class="count" id="adult-count">1</p>
                      <p class="increment" data-target="adult">+</p>
                    </div>
                  </div>

                  <div class="row">
                    <div class="colom">
                      <h4>Anak</h4>
                      <p>Usia penumpang 2-11 tahun</p>
                    </div>
                    <div class="counter">
                      <p class="decrement" data-target="child">-</p>
                      <p class="count" id="child-count">0</p>
                      <p class="increment" data-target="child">+</p>
                    </div>
                  </div>
                </div>

                <div class="section">
                  <h1>Pilih Kelas Kabin Pesawat</h1>
                  <div class="cabin-class-section">
                    <input type="radio" id="economy" name="cabin_class" value="Economy" checked>
                    <label for="economy">
                      Economy Class
                      <i class="ri-checkbox-circle-line"></i>
                    </label>
                    <input type="radio" id="business" name="cabin_class" value="Business">
                    <label for="business">
                      Business Class
                      <i class="ri-checkbox-circle-line"></i>
                    </label>
                    <input type="radio" id="first" name="cabin_class" value="First">
                    <label for="first">
                      First Class
                      <i class="ri-checkbox-circle-line"></i>
                    </label>
                  </div>

                  <p class="next-button">Selanjutnya</p>
                </div>
              </div>
            </div>
            <div class="custom-input">
              <span><i class="ri-codepen-line"></i></span>
              <input id="search" name="promo_code" type="text" placeholder="Kode Promo">

              <ul id="dropdown" class="dropdown"></ul>
            </div>
            <button type="submit"><i class="ri-search-line"></i></button>
          </div>
        </form>
      </div>
    </header>

    <a href="#" class="toTopBtn"><i class="ri-arrow-up-s-line"></i>  </a>

    <section class="journey__container">
      <div class="section__container penawaran" data-aos="zoom-in-down" data-aos-duration="1500">
        <div class="top-container">
          <h3>Penawaran Terbaik untuk Perjalanan Anda</h3>
          <a href="#">Lebih Banyak</a>
        </div>
        <div class="swiper">
            <div class="swiper-wrapper">
            <div class="swiper-slide"></div>
            <div class="swiper-slide"></div>
            <div class="swiper-slide"></div>
            <div class="swiper-slide"></div>
            <div class="swiper-slide"></div>
            <div class="swiper-slide"></div>
          </div>
        </div>
      </div>
    </section>

    <section class="banner__container">
      <div class="section__container">
        <div class="banner__content">
          <div class="top-content">
            <img src="https://goodmockups.com/wp-content/uploads/2019/09/Free-Floating-Credit-Cards-Mockup-PSD.jpg" alt=""
            data-aos="fade-right"
            data-aos-offset="300"
            data-aos-duration="500"
            data-aos-easing="ease-in-sine">
            <div class="content" data-aos="fade-up" data-aos-duration="1500">
              <h2>Dapatkan Banyak Keuntungan Saat Terbang: Setiap Miles Berarti!</h2>
              <p>
                Setiap perjalanan bersama Ticket Indonesia sangatlah berharga.
                Dapatkan miles saat Anda terbang bersama kami dan maskapai partner kami,
                serta berbagai keuntungan eksklusif dan istimewa untuk Anda.
                Jangan tunggu lagi, segera daftar sekarang!
              </p>
            </div>
          </div>
          <div class="image"
            data-aos="fade-left"
            data-aos-duration="1500">
            <div class="image-content">
              <img src="{{ ('frontend/assets/beli.webp') }}" alt="">
              <p>Beli Miles</p>
            </div>
            <div class="image-content">
              <img src="{{ ('frontend/assets/transfer.webp') }}" alt="">
              <p>Transfer Miles</p>
            </div>
            <div class="image-content">
              <img src="{{ ('frontend/assets/penukaran.webp') }}" alt="">
              <p>Penukaran Miles</p>
            </div>
            <div class="image-content">
              <img src="{{ ('frontend/assets/klaim.webp') }}" alt="">
              <p>Klaim Miles Yang Hilang</p>
            </div>
            <div class="image-content">
              <img src="{{ ('frontend/assets/calc.webp') }}" alt="">
              <p>Kalkulator Miles</p>
            </div>
          </div>
        </div>
      </div>
    </section>

  <script src="{{ asset ('frontend/js/main.js') }}"></script>
  <script src="{{ asset ('frontend/js/validate.js') }}"></script>
  <script src="{{ asset ('frontend/js/action.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
  <script>
      const swiper = new Swiper('.swiper', {
      // Optional parameters
      direction: 'horizontal',
      loop: true,

      // Navigation arrows
      navigation: {
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev',
      },
      });
  </script>
    @if (session('error'))
      <script>
          Swal.fire({
              toast: true,
              position: 'bottom-start',
              icon: 'error',
              title: '{{ session('error') }}',
              showConfirmButton: false,
              timer: 3000,
              timerProgressBar: true,
              didOpen: (toast) => {
                  toast.addEventListener('mouseenter', Swal.stopTimer)
                  toast.addEventListener('mouseleave', Swal.resumeTimer)
              }
          })
      </script>
    @endif
@endsection