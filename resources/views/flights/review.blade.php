<!-- NAV -->
@extends('flights.navbar')

<!-- CSS -->
@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/ticket-review.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
@endpush

<!-- CONTENT -->
@section('content')
    @php
        $arrival = $flights->segments->first()->airport->city;
        $departure = $flights->segments->last()->airport->city;

        $arrivalCode = $flights->segments->first()->airport->iata_code;
        $departureCode = $flights->segments->last()->airport->iata_code;

        $departureTime = \Carbon\Carbon::parse($flights->segments->first()->time);
        $arrivalTime = \Carbon\Carbon::parse($flights->segments->last()->time);
        $duration = $departureTime->diff($arrivalTime);
    @endphp
    <section class="main-section">
        <div class="container">
            <a href="javascript:history.back();"> < Kembali</a>
            <h2>Tinjau Pemesanan Perjalanan Anda</h2>

            <div class="card-kontak">
                <div class="top-detail">
                    <div class="detail">
                        <h3>Detail Kontak</h3>
                        <div class="detail-text">
                            <p>Telepon Seluler:</p>
                            <p>+62{{ $reviewData['telepon'] ?? '' }}</p>
                        </div>
                        <div class="detail-text">
                            <p>Alamat E-mail:</p>
                            <p>{{ $reviewData['email'] ?? '' }}</p>
                        </div>
                    </div>
                    <div class="detail">
                        <h3>Detail Penumpang</h3>
                        <div class="detail-text">
                            <p>Nama:</p>
                            <p>{{ $reviewData['sapaan'] ?? '' }}. {{ Str::title($reviewData['namadepan']) }} {{ Str::title($reviewData['namabelakang']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="cards-container">
                    <div class="card-wrapper">
                        <div class="card-main" onclick="dropPerjalanan(this)">
                            <div class="card-content">
                                <div class="card-logo">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="Group 1303"><path id="Vector" d="M23.6875 0.954786C23.3139 0.347595 22.6631 0 21.9011 0C21.4579 0 21.0019 0.116798 20.5459 0.346795C19.004 1.12598 17.0412 2.53396 14.9816 4.31434L10.8033 3.84995L11.5605 3.09236L10.7969 2.32837L9.4281 3.69675L5.07176 3.21315L5.97975 2.30517L5.21536 1.54078L3.69658 3.06036L0.508626 2.70596C-0.278563 2.61836 -0.126566 4.59673 0.788622 5.02353L9.93609 9.28747C8.17292 11.2574 5.79455 14.1658 4.91616 16.3958L0.90462 15.9502C0.633424 15.9206 0.685423 16.6002 1.00022 16.747C3.02459 17.6901 4.08698 18.1857 4.64537 18.4461C4.65817 18.4881 4.67537 18.5281 4.69177 18.5681C3.92218 19.4973 3.48978 20.2021 3.64618 20.3573C3.80058 20.5113 4.50137 20.0813 5.42656 19.3141C5.46816 19.3317 5.51135 19.3489 5.55775 19.3637L7.25213 23.0001C7.39933 23.3153 8.07932 23.3661 8.04932 23.0957L7.60572 19.0953C9.5501 18.3177 12.2141 16.3326 14.7192 14.0782L18.9748 23.2101C19.402 24.1273 21.3811 24.2777 21.2935 23.4897L20.9391 20.3013L22.4579 18.7829L21.6935 18.0185L20.7863 18.9261L20.3027 14.5694L21.6703 13.2022L20.9059 12.4374L20.1495 13.1942L19.6856 9.01787C21.4667 6.9583 22.8747 4.99553 23.6531 3.45355C24.1031 2.56036 24.1155 1.64958 23.6875 0.954786ZM22.9679 3.10796C21.8975 5.22873 19.4852 8.33988 16.3596 11.4646C12.9844 14.8406 9.6289 17.3806 7.51653 18.2993L7.42373 17.4602C9.00651 15.8434 10.0837 14.3798 9.85409 14.147C9.6213 13.9158 8.15732 14.9938 6.54014 16.577L5.69575 16.483C6.61694 14.371 9.1625 11.013 12.5357 7.63989C15.6608 4.51514 18.7716 2.10277 20.8919 1.03159C21.2535 0.849588 21.5959 0.767189 21.9015 0.767189C22.9935 0.766789 23.6187 1.81717 22.9679 3.10796Z" fill="#002F5F"></path><path id="Vector_2" d="M20.2975 1.62261L18.9795 2.44139C19.5815 2.2334 20.4023 2.49139 20.8787 2.87179L21.9358 1.815C21.4999 1.47861 20.8919 1.42261 20.2975 1.62261ZM21.1283 3.12139C21.5083 3.59778 21.7663 4.41857 21.5583 5.02016L22.377 3.70218C22.577 3.10739 22.5206 2.49979 22.185 2.0642L21.1283 3.12139Z" fill="#002F5F"></path></g></svg>
                                    <div class="card-text">
                                        <h3>Rencana Perjalanan Anda</h3>
                                        <p>Ringkasan penerbangan Anda</p>
                                    </div>
                                </div>
                                <div class="card-price">
                                    <h4>IDR {{ number_format($finalPrice, 0, ',', ',') }}</h4>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="Vector"><path id="Vector_2" d="M9 18C13.9707 18 18 13.9707 18 9C18 4.0293 13.9707 0 9 0C4.0293 0 0 4.0293 0 9C0 13.9707 4.0293 18 9 18ZM5.1228 7.3647L9 11.2419L12.8772 7.3647C12.9827 7.2592 13.1258 7.19993 13.275 7.19993C13.4242 7.19993 13.5673 7.2592 13.6728 7.3647C13.7783 7.4702 13.8376 7.6133 13.8376 7.7625C13.8376 7.9117 13.7783 8.0548 13.6728 8.1603L9.3978 12.4353C9.34556 12.4875 9.28355 12.529 9.21529 12.5573C9.14704 12.5856 9.07388 12.6001 9 12.6001C8.92612 12.6001 8.85296 12.5856 8.78471 12.5573C8.71645 12.529 8.65443 12.4875 8.6022 12.4353L4.3272 8.1603C4.2217 8.0548 4.16243 7.9117 4.16243 7.7625C4.16243 7.6133 4.2217 7.4702 4.3272 7.3647C4.4327 7.2592 4.5758 7.19993 4.725 7.19993C4.8742 7.19993 5.0173 7.2592 5.1228 7.3647Z" fill="#008193"></path></g></svg>
                                </div>
                            </div>
                            <div id="dropdown-content">
                                <div class="card-text">
                                    <h3>{{ $arrival }} ({{ $arrivalCode }}) ke {{ $departure }} ({{ $departureCode }})</h3>
                                    <p>Minggu 27 April - Total Durasi {{ $duration->h }}h {{ $duration->i }}m - Penerbangan Langsung</p>
                                    <div class="content-rencana">
                                        <div class="rencana-container">
                                            <div class="rencana-main">
                                                <h4>{{ $arrivalTime->format('H:i') }}</h4>
                                                <h5>{{ $arrival }} ({{ $arrivalCode }})</h5>
                                                <p>{{ $flights->segments->first()->airport->name }}</p>
                                            </div>
                                            <i class="ri-arrow-right-line"></i>
                                            <div class="rencana-main">
                                                <h4>{{ $departureTime->format('H:i') }}</h4>
                                                <h5>{{ $departure }} ({{ $departureCode }})</h5>
                                                <p>{{ $flights->segments->last()->airport->name }}</p>
                                            </div>
                                        </div>
                                        <div class="rencana-container column">
                                            <h4>{{ $duration->h }}h {{ $duration->i }}m</h4>
                                            <h5>Langsung</h5>
                                        </div>
                                        <div class="rencana-container column">
                                            <h4>{{ $selectedClass->class_type }} Class</h4>
                                            <p>{{ $flights->airline->name }} ({{ $flights->airline->code }}) - {{ $flights->airline->name }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-wrapper">
                        <div class="card-main" onclick="dropPerjalanan(this)">
                            <div class="card-content">
                                <div class="card-logo">
                                    <svg width="22" height="24" viewBox="0 0 22 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="Vector"><path id="Vector_2" fill-rule="evenodd" clip-rule="evenodd" d="M5.18833 0H16.8117C18.2282 0 18.9359 1.25167e-07 19.5079 0.195596C20.0472 0.383257 20.5352 0.690482 20.9339 1.09339C21.3326 1.49631 21.6314 1.98406 21.8069 2.51874C22 3.09713 22 3.81232 22 5.24389V22.0483C22 23.0779 20.7961 23.6251 20.0347 22.9411C19.821 22.7473 19.5409 22.6397 19.25 22.6397C18.9591 22.6397 18.679 22.7473 18.4653 22.9411L17.875 23.4715C17.5007 23.8113 17.0097 24 16.5 24C15.9903 24 15.4993 23.8113 15.125 23.4715C14.7507 23.1317 14.2597 22.943 13.75 22.943C13.2403 22.943 12.7493 23.1317 12.375 23.4715C12.0007 23.8113 11.5097 24 11 24C10.4903 24 9.99925 23.8113 9.625 23.4715C9.25075 23.1317 8.75975 22.943 8.25 22.943C7.74025 22.943 7.24925 23.1317 6.875 23.4715C6.50075 23.8113 6.00975 24 5.5 24C4.99025 24 4.49925 23.8113 4.125 23.4715L3.53467 22.9411C3.32104 22.7473 3.04086 22.6397 2.75 22.6397C2.45914 22.6397 2.17896 22.7473 1.96533 22.9411C1.20389 23.6251 0 23.0779 0 22.0483V5.24389C0 3.81232 -1.82125e-08 3.09593 0.193111 2.51994C0.559778 1.42437 1.40922 0.565188 2.49211 0.195596C3.06411 1.25167e-07 3.77178 0 5.18833 0ZM14.7388 7.79983C14.8992 7.62168 14.9813 7.38844 14.9671 7.15107C14.9529 6.91369 14.8436 6.69147 14.6631 6.53295C14.4826 6.37442 14.2455 6.29248 14.0037 6.30501C13.7618 6.31755 13.5348 6.42355 13.3723 6.59986L9.691 10.6486L8.62767 9.47979C8.46516 9.30349 8.23818 9.19749 7.99633 9.18495C7.75447 9.17241 7.51739 9.25436 7.33687 9.41288C7.15636 9.57141 7.04708 9.79363 7.0329 10.031C7.01873 10.2684 7.10081 10.5016 7.26122 10.6798L9.00656 12.5997C9.09254 12.6943 9.19791 12.77 9.31576 12.8218C9.4336 12.8736 9.56127 12.9004 9.69039 12.9004C9.81951 12.9004 9.94718 12.8736 10.065 12.8218C10.1829 12.77 10.2882 12.6943 10.3742 12.5997L14.74 7.79983H14.7388ZM5.5 15.2997C5.25689 15.2997 5.02373 15.3945 4.85182 15.5633C4.67991 15.732 4.58333 15.961 4.58333 16.1996C4.58333 16.4383 4.67991 16.6672 4.85182 16.836C5.02373 17.0048 5.25689 17.0996 5.5 17.0996H16.5C16.7431 17.0996 16.9763 17.0048 17.1482 16.836C17.3201 16.6672 17.4167 16.4383 17.4167 16.1996C17.4167 15.961 17.3201 15.732 17.1482 15.5633C16.9763 15.3945 16.7431 15.2997 16.5 15.2997H5.5Z" fill="#002F5F"></path></g></svg>
                                    <div class="card-text">
                                        <h3>Rincian Biaya</h3>
                                        <p>Jumlah tarif lengkap yang harus dibayar oleh penumpang</p>
                                    </div>
                                </div>
                                <div class="card-price">
                                    <div class="card-price">
                                        <h4>IDR {{ number_format($finalPrice, 0, ',', ',') }}</h4>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="Vector"><path id="Vector_2" d="M9 18C13.9707 18 18 13.9707 18 9C18 4.0293 13.9707 0 9 0C4.0293 0 0 4.0293 0 9C0 13.9707 4.0293 18 9 18ZM5.1228 7.3647L9 11.2419L12.8772 7.3647C12.9827 7.2592 13.1258 7.19993 13.275 7.19993C13.4242 7.19993 13.5673 7.2592 13.6728 7.3647C13.7783 7.4702 13.8376 7.6133 13.8376 7.7625C13.8376 7.9117 13.7783 8.0548 13.6728 8.1603L9.3978 12.4353C9.34556 12.4875 9.28355 12.529 9.21529 12.5573C9.14704 12.5856 9.07388 12.6001 9 12.6001C8.92612 12.6001 8.85296 12.5856 8.78471 12.5573C8.71645 12.529 8.65443 12.4875 8.6022 12.4353L4.3272 8.1603C4.2217 8.0548 4.16243 7.9117 4.16243 7.7625C4.16243 7.6133 4.2217 7.4702 4.3272 7.3647C4.4327 7.2592 4.5758 7.19993 4.725 7.19993C4.8742 7.19993 5.0173 7.2592 5.1228 7.3647Z" fill="#008193"></path></g></svg>
                                    </div>
                                </div>
                            </div>
                            <div id="dropdown-content">
                                <div class="rencana-container">
                                    <div class="card-text">
                                        <h3>Layanan</h3>
                                        <ul class="layanan-list">
                                            <li>Beban Transportasi Udara</li>
                                            <li>Tarif basis</li>
                                            <li>Pajak, biaya, dan beban</li>
                                            <li>Fuel Surcharges (YQAC)</li>
                                            <li>Airport Passenger Service Charge - INDONESIA</li>
                                            <li>Value Added Tax - INDONESIA</li>
                                            <li>P4AS</li>
                                            <li>Total Pajak, biaya, dan beban</li>
                                            <li>Total per penumpang</li>
                                            <li>Dewasa 1</li>
                                            <li>Total harga penumpang</li>
                                        </ul>
                                    </div>
                                    <div class="card-text">
                                        <h3>Harga</h3>
                                        <ul class="layanan-list">
                                            <li>-</li>
                                            <li>-</li>
                                            <li>-</li>
                                            <li>IDR 247,700</li>
                                            <li>IDR 102,205</li>
                                            <li>IDR 272,500</li>
                                            <li>IDR 5,000</li>
                                            <li>IDR 627,405</li>
                                            <li>-</li>
                                            <li>IDR {{ number_format($finalPrice, 0, ',', ',') }}</li>
                                            <li>IDR {{ number_format($finalPrice, 0, ',', ',') }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-kontak">
                <div class="top-detail column">
                    <div class="detail">
                        <h3>Metode Pengiriman</h3>
                        <h4>Tiket elektronik</h4>
                    </div>
                    <div class="detail row">
                        <div class="detail-icon">
                            <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="22" r="22" fill="#FAFCFF"></circle><path d="M18.67 25.9938L28.9 23.4625C29.2 23.3875 29.4248 23.2139 29.5744 22.9416C29.7248 22.6701 29.76 22.3938 29.68 22.1125C29.6 21.8313 29.4248 21.6201 29.1544 21.4791C28.8848 21.3389 28.6 21.3062 28.3 21.3812L25.36 22.1125L20.89 18.2031C20.79 18.1094 20.6652 18.0437 20.5156 18.0062C20.3652 17.9688 20.22 17.9688 20.08 18.0062C19.74 18.1 19.52 18.2687 19.42 18.5125C19.32 18.7562 19.35 19.0188 19.51 19.3L21.76 23.0125L18.88 23.6875L17.59 22.7594C17.53 22.7219 17.4548 22.6938 17.3644 22.675C17.2748 22.6562 17.19 22.6562 17.11 22.675C16.87 22.7313 16.71 22.8531 16.63 23.0406C16.55 23.2281 16.57 23.425 16.69 23.6312L17.98 25.7406C18.06 25.8531 18.16 25.9326 18.28 25.9791C18.4 26.0264 18.53 26.0313 18.67 25.9938ZM12.4 31C11.74 31 11.1752 30.7799 10.7056 30.3396C10.2352 29.8986 10 29.3687 10 28.75V24.25C10.66 24.25 11.2252 24.0295 11.6956 23.5885C12.1652 23.1482 12.4 22.6187 12.4 22C12.4 21.3813 12.1652 20.8514 11.6956 20.4104C11.2252 19.9701 10.66 19.75 10 19.75V15.25C10 14.6312 10.2352 14.1017 10.7056 13.6615C11.1752 13.2205 11.74 13 12.4 13H31.6C32.26 13 32.8252 13.2205 33.2956 13.6615C33.7652 14.1017 34 14.6312 34 15.25V28.75C34 29.3687 33.7652 29.8986 33.2956 30.3396C32.8252 30.7799 32.26 31 31.6 31H12.4Z" fill="#484848"></path></svg>
                            <p>Inilah cara yang hemat waktu dan tanpa kertas untuk bepergia</p>
                        </div>
                        <div class="detail-icon">
                            <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="22" cy="22" r="22" fill="#FAFCFF"></circle><path d="M22.5238 28.8333C22.5238 25.3394 25.3419 22.5 28.8095 22.5C29.9619 22.5 31.0305 22.8167 31.9524 23.355V15.1111C31.9524 14.5512 31.7316 14.0142 31.3387 13.6183C30.9458 13.2224 30.4128 13 29.8571 13H13.0952C11.9324 13 11 13.9394 11 15.1111V27.7778C11 28.3377 11.2207 28.8746 11.6137 29.2706C12.0066 29.6665 12.5395 29.8889 13.0952 29.8889H22.6181C22.5657 29.5406 22.5238 29.1922 22.5238 28.8333ZM13.0952 17.2222V15.1111L21.4762 20.3889L29.8571 15.1111V17.2222L21.4762 22.5L13.0952 17.2222ZM29.8571 32V29.8889H25.6667V27.7778H29.8571V25.6667L33 28.8333L29.8571 32Z" fill="#484848"></path></svg>
                            <p>Referensi tiket elektronik akan dikirimkan melalui e-mail Anda</p>
                        </div>
                    </div>
                </div>
                <form action="{{ route('flights.payment') }}" method="POST" autocomplete="off" class="main-payment">
                    @csrf
                    <input type="hidden" name="price" value="{{ $selectedClass->price }}">
                    <input type="hidden" name="from" value="{{ $arrival }}">
                    <input type="hidden" name="to" value="{{ $departure }}">
                    <input type="hidden" name="fromcode" value="{{ $arrivalCode }}">
                    <input type="hidden" name="tocode" value="{{ $departureCode }}">
                    <input type="hidden" name="fromtime" value="{{ $arrivalTime->format('H:i') }}">
                    <input type="hidden" name="totime" value="{{ $departureTime->format('H:i') }}">
                    <input type="hidden" name="flight_id" value="{{ $flights->id }}">
                    <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">

                    <p>Pembayaran Online</p>
                    <p>Anda akan diarahkan ke halaman eksternal bila mengklik tombol lanjutkan ke pembayaran.</p>
                    <h4>Metode pembayaran yang tersedia antara lain</h4>
                    <ul>
                        <li>Credit/Debit Card (Visa, Master, JCB, Amex, BCA Card)</li>
                        <li>PayPal*</li>
                        <li>Ideal*</li>
                        <li>Bank transfer (ATM, VA Bank)*</li>
                        <li>PayLater*</li>
                        <li>Instant Payment*</li>
                        <li>Retail Outlets*</li>
                    </ul>
                    <p>*Berlaku untuk negara tertentu</p>
                    <label>
                        <input type="checkbox" id="agreeBox">
                        <p>Ya, Saya telah membaca dan menerima <a href="">Syarat & Ketentuan, Persyaratan Pembelian.*</a></p>
                    </label>
                    <button class="btn-solid" id="paymentBtn">Lanjutkan ke Pembayaran</button>
                </form>
            </div>
        </div>
    </section>
    <script>
        function dropPerjalanan(element) {
            element.classList.toggle("expanded");
        }

        const checkbox = document.getElementById('agreeBox');
        const button = document.getElementById('paymentBtn');

        checkbox.addEventListener('change', () => {
            if (checkbox.checked) {
                button.classList.add('active');
                button.disabled = false;
            } else {
                button.classList.remove('active');
                button.disabled = true;
            }
        });

        document.getElementById('paymentBtn').addEventListener('click', function (e) {
            var agree = document.getElementById('agreeBox');
            if (!agree.checked) {
                e.preventDefault(); // Mencegah form submit
                alert('Silakan setujui syarat & ketentuan terlebih dahulu.');
            }
        });
  </script>
@endsection

<!-- FOOTER -->
@section('footer')
    @include('flights.footer')
@endsection