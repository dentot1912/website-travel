<!-- NAV -->
@extends('flights.navbar')

<!-- CSS -->
@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/ticket-detail.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
@endpush

<!-- CONTENT -->    
@section('content')
    @php
        $departureTime = \Carbon\Carbon::parse($flights->segments->first()->time);
        $arrivalTime = \Carbon\Carbon::parse($flights->segments->last()->time);
        $duration = $departureTime->diff($arrivalTime);
    @endphp
    <section class="main-section">
        <div class="container">
            <a href="javascript:history.back();"> < Kembali</a>
            <div class="detail-section">
                <div class="section-left">
                    <div class="detail-passenger">
                        <h2>Ringkasan Perjalanan Anda</h2>
                        <div class="card">
                            <div class="top-card">
                                <i class="ri-flight-takeoff-line"></i>
                                <p>Penerbangan Pergi</p>
                            </div>
                            <div class="card-content">
                                <div class="card-title">
                                    <h1>{{ $flights->segments->first()->airport->city }} ({{ $flights->segments->first()->airport->iata_code }}) ke 
                                        {{ $flights->segments->last()->airport->city }} ({{ $flights->segments->last()->airport->iata_code }})</h1>
                                    <p>Selasa, 25 Februari</p>
                                </div>
                                <div class="content">
                                    <div class="content-destination">
                                        <div class="content-jadwal">
                                            <h5>{{ $departureTime->format('H:i') }}</h5>
                                            <p>{{ $flights->segments->first()->airport->iata_code }}</p>
                                        </div>
                                        <i class="ri-arrow-right-line"></i>
                                        <div class="line"></div>
                                        <div class="content-jadwal">
                                            <h5>{{ $arrivalTime->format('H:i') }}</h5>
                                            <p>{{ $flights->segments->last()->airport->iata_code }}</p>
                                        </div>
                                    </div>
                                    <div class="content-detail">
                                        <div class="content-jadwal">
                                            <h5>
                                                {{ $duration->h }}h 
                                                {{ $duration->i }}m
                                            </h5>
                                            <p>Langsung</p>
                                        </div>
                                        <div class="content-jadwal">
                                            <h5>{{ $selectedClass->class_type }} Class</h5>
                                            <p>Boeing 737- ({{ $flights->airline->code }}) - {{ $flights->airline->name }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-action">
                                <a href="javascript:history.back();"><svg xmlns="http://www.w3.org/2000/svg" width="16px" height="16px" viewBox="0 0 18 18" fill="none"><path d="M3.82351 4.76465H2.88234C2.38311 4.76465 1.90433 4.96297 1.55132 5.31597C1.19832 5.66898 1 6.14776 1 6.64699V15.1175C1 15.6168 1.19832 16.0955 1.55132 16.4485C1.90433 16.8015 2.38311 16.9999 2.88234 16.9999H11.3529C11.8521 16.9999 12.3309 16.8015 12.6839 16.4485C13.0369 16.0955 13.2352 15.6168 13.2352 15.1175V14.1764" stroke="#0069B3" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12.2942 2.88244L15.1178 5.70595M16.4213 4.3742C16.792 4.00352 17.0002 3.50077 17.0002 2.97656C17.0002 2.45234 16.792 1.9496 16.4213 1.57892C16.0506 1.20824 15.5479 1 15.0236 1C14.4994 1 13.9967 1.20824 13.626 1.57892L5.70605 9.47063V12.2941H8.52957L16.4213 4.3742Z" stroke="#0069B3" stroke-linecap="round" stroke-linejoin="round"></path></svg> Modifikasi Penerbangan</a>
                                <a href="#">Detail Penerbangan <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 18" width="16px" height="16px" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M9 0C10.1819 0 11.3522 0.232792 12.4442 0.685083C13.5361 1.13737 14.5282 1.80031 15.364 2.63604C16.1997 3.47177 16.8626 4.46392 17.3149 5.55585C17.7672 6.64778 18 7.8181 18 9C18 10.1819 17.7672 11.3522 17.3149 12.4442C16.8626 13.5361 16.1997 14.5282 15.364 15.364C14.5282 16.1997 13.5361 16.8626 12.4442 17.3149C11.3522 17.7672 10.1819 18 9 18C6.61305 18 4.32387 17.0518 2.63604 15.364C0.948212 13.6761 0 11.3869 0 9C0 6.61305 0.948212 4.32387 2.63604 2.63604C4.32387 0.948212 6.61305 0 9 0ZM6.707 7.293C6.5184 7.11084 6.2658 7.01005 6.0036 7.01233C5.7414 7.0146 5.49059 7.11977 5.30518 7.30518C5.11977 7.49059 5.0146 7.7414 5.01233 8.0036C5.01005 8.2658 5.11084 8.5184 5.293 8.707L8.293 11.707C8.48053 11.8945 8.73484 11.9998 9 11.9998C9.26516 11.9998 9.51947 11.8945 9.707 11.707L12.707 8.707C12.8892 8.5184 12.99 8.2658 12.9877 8.0036C12.9854 7.7414 12.8802 7.49059 12.6948 7.30518C12.5094 7.11977 12.2586 7.0146 11.9964 7.01233C11.7342 7.01005 11.4816 7.11084 11.293 7.293L9 9.586L6.707 7.293Z" fill="currentColor"></path></svg></a>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('flights.review') }}" method="POST" id="detailForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $flights->id }}">
                        <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                        <div class="detail-passenger">
                            <h2>Detail Penumpang</h2>
                            <h4>Nama penumpang harus sesuai dengan KTP atau Paspor</h4>
                            <div class="detail-content">
                                <h1>Detail Kontak</h1>
                                <p>Untuk pemberitahuan dan konfirmasi pemesanan, voucher, promo dan e-ticket penerbangan {{ $flights->airline->name }}</p>
                                <h3>Kontak Telepon atau Telepon Seluler</h3>
                                <div class="form-phone">
                                    <div class="label-container">Telepon Seluler <span>*</span></div>
                                    <input class="contact-input" type="text" name="telepon" id="telepon" placeholder="Telepon Seluler" onblur="validateEmail(this)">
                                    <span class="error-message" id="error-message">Telepon Seluler harus diisi</span>
                                </div>
                                <h3>Kontak E-mail</h3>
                                <div class="contact-group">
                                    <div class="form-group">
                                        <div class="label-container">E-mail <span>*</span></div>
                                        <input class="contact-input" type="email" name="email" id="email" placeholder="Alamat E-mail" onblur="validateEmail(this)">
                                        <span class="error-message" id="error-message">Alamat E-mail harus diisi</span>
                                    </div>
                                    <div class="form-group">
                                        <div class="label-container">Konfirmasi E-mail <span>*</span></div>
                                        <input class="contact-input" type="email" name="email2" id="email-confirm" placeholder="Alamat E-mail" onblur="validateEmail(this)">
                                        <span class="error-message" id="error-message">Alamat E-mail harus diisi</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="detail-passenger">
                            <div class="detail-content">
                                <h1>Detail Penumpang</h1>
                                <p>Pastikan nama penumpang harus sesuai dengan yang tertulis di KTP/Paspor.</p>
                                <h3>Dewasa 1</h3>
                                <div class="contact-group">
                                    <div class="form-group">
                                        <div class="label-container">Sapaan <span>*</span></div>
                                        <input class="contact-input down" type="text" name="sapaan" id="sapaan" readonly onclick="toggleDropdown()" placeholder="Pilih Sapaan">
                                        <div class="group-icon">
                                            <label onclick="clearSapa()" for="sapaan"><i class="ri-close-line"></i></label>
                                            <label id="sapa" for="sapaan"><i class="ri-arrow-drop-down-line"></i></label>
                                        </div>
                                        <ul id="dropdownMenu" class="dropdown-menu">
                                            <li onclick="selectItem('Bpk')">Bpk</li>
                                            <li onclick="selectItem('Ibu')">Ibu</li>
                                            <li onclick="selectItem('Nona (Miss)')">Nona (Miss)</li>
                                            <li onclick="selectItem('Nn')">Nn</li>
                                            <li onclick="selectItem('Master (Mstr)')">Master (Mstr)</li>
                                        </ul>
                                        <span class="error-message" id="error-message">Sapaan harus diisi</span>
                                    </div>
                                    <div class="form-group">
                                        <div class="label-container">NIK (Opsional) <span>*</span></div>
                                        <input class="contact-input" type="text" name="nik" id="nik" placeholder="NIK (Opsional)">
                                    </div>
                                    <div class="form-group">
                                        <div class="label-container">Nama Depan <span>*</span></div>
                                        <input class="contact-input" type="text" name="namadepan" id="nama-depan" placeholder="Nama Depan" onblur="validateEmail(this)">
                                        <span class="error-message" id="error-message">Nama Depan harus diisi</span>
                                    </div>
                                    <div class="form-group">
                                        <div class="label-container">Nama Belakang <span>*</span></div>
                                        <input class="contact-input" type="text" name="namabelakang" id="nama-belakang" placeholder="Nama Belakang" onblur="validateEmail(this)">
                                        <span class="error-message" id="error-message">Nama Belakang harus diisi</span>
                                    </div>
                                    <div class="form-group">
                                        <div class="label-container">Tanggal Lahir <span>*</span></div>
                                        <input class="contact-input" type="date" name="tanggallahir" id="tanggal-lahir" placeholder="Tanggal Lahir" onblur="validateEmail(this)">
                                        <span class="error-message" id="error-message">Tanggal Lahir harus diisi</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="detail-passenger">
                            <div class="detail-content-tarif">
                                <h6>Catatan Tarif</h6>
                                <ul>
                                    <li>Tarif ini disetujui secara bilateral antara {{ $flights->airline->name }} dan maskapai yang dipilih.</li>
                                    <li>Untuk memastikan bahwa Anda mendapatkan tarif ini, reservasi harus dilakukan sekarang.</li>
                                    <li>Aturan dan pembatasan tertentu dapat berlaku untuk tarif ini.</li>
                                    <li>Termasuk pajak kecuali jika pajak bandara lokal dipungut pada saat mendaftar.</li>
                                    <li>Kepada penumpang dengan kebutuhan khusus, mohon menghubungi call center 24 jam kami di nomor 0804 1 807 807 atau +62 21 2351 9999 setelah melakukan transaksi.</li>
                                    <li>Untuk memastikan bahwa Anda mendapatkan tiket dengan tarif yang tertera, tiket harus dibeli di negara keberangkatan.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="button-group">
                            <button type="submit" class="btn-outline">Lanjutkan ke pembayaran</button>
                            <button class="btn-solid">Lanjutkan ke layanan tambahan</button>
                        </div>
                    </form>
                </div>
                <div class="card-ticket">
                    <div class="top-card">
                        <div class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="14" viewBox="0 0 20 14" fill="none"><path d="M0 2.1C0 1.54305 0.197544 1.0089 0.549175 0.615076C0.900805 0.221249 1.37772 0 1.875 0H18.125C18.6223 0 19.0992 0.221249 19.4508 0.615076C19.8025 1.0089 20 1.54305 20 2.1V4.2C20 4.38565 19.9342 4.5637 19.8169 4.69497C19.6997 4.82625 19.5408 4.9 19.375 4.9C18.8777 4.9 18.4008 5.12125 18.0492 5.51508C17.6975 5.9089 17.5 6.44305 17.5 7C17.5 7.55695 17.6975 8.0911 18.0492 8.48492C18.4008 8.87875 18.8777 9.1 19.375 9.1C19.5408 9.1 19.6997 9.17375 19.8169 9.30502C19.9342 9.4363 20 9.61435 20 9.8V11.9C20 12.457 19.8025 12.9911 19.4508 13.3849C19.0992 13.7788 18.6223 14 18.125 14H1.875C1.37772 14 0.900805 13.7788 0.549175 13.3849C0.197544 12.9911 0 12.457 0 11.9L0 9.8C0 9.61435 0.065848 9.4363 0.183058 9.30502C0.300269 9.17375 0.45924 9.1 0.625 9.1C1.12228 9.1 1.59919 8.87875 1.95083 8.48492C2.30246 8.0911 2.5 7.55695 2.5 7C2.5 6.44305 2.30246 5.9089 1.95083 5.51508C1.59919 5.12125 1.12228 4.9 0.625 4.9C0.45924 4.9 0.300269 4.82625 0.183058 4.69497C0.065848 4.5637 0 4.38565 0 4.2V2.1ZM5 3.5C5 3.68565 5.06585 3.8637 5.18306 3.99497C5.30027 4.12625 5.45924 4.2 5.625 4.2H14.375C14.5408 4.2 14.6997 4.12625 14.8169 3.99497C14.9342 3.8637 15 3.68565 15 3.5C15 3.31435 14.9342 3.1363 14.8169 3.00503C14.6997 2.87375 14.5408 2.8 14.375 2.8H5.625C5.45924 2.8 5.30027 2.87375 5.18306 3.00503C5.06585 3.1363 5 3.31435 5 3.5ZM5 10.5C5 10.6857 5.06585 10.8637 5.18306 10.995C5.30027 11.1263 5.45924 11.2 5.625 11.2H14.375C14.5408 11.2 14.6997 11.1263 14.8169 10.995C14.9342 10.8637 15 10.6857 15 10.5C15 10.3143 14.9342 10.1363 14.8169 10.005C14.6997 9.87375 14.5408 9.8 14.375 9.8H5.625C5.45924 9.8 5.30027 9.87375 5.18306 10.005C5.06585 10.1363 5 10.3143 5 10.5ZM5 7C5 7.3713 5.1317 7.7274 5.36612 7.98995C5.60054 8.2525 5.91848 8.4 6.25 8.4H13.75C14.0815 8.4 14.3995 8.2525 14.6339 7.98995C14.8683 7.7274 15 7.3713 15 7C15 6.6287 14.8683 6.2726 14.6339 6.01005C14.3995 5.7475 14.0815 5.6 13.75 5.6H6.25C5.91848 5.6 5.60054 5.7475 5.36612 6.01005C5.1317 6.2726 5 6.6287 5 7Z" fill="currentColor"></path></svg>
                            <h1>Pesanan Perjalanan Anda</h1>
                        </div>
                        <div class="card-passenger">
                            <h4>1 Penumpang</h4>
                            <p>1 Dewasa</p>
                        </div>
                    </div>
                    <div class="ticket-content">
                        <div class="detail-ticket">
                            <h4>Pergi</h4>
                            <a href="#">Detail</a>
                        </div>
                        <div class="detail-ticket">
                            <h5>Selasa, 25 Februari</h5>
                        </div>
                        <div class="detail-ticket">
                            <p>{{ $flights->segments->first()->airport->city }} ({{ $flights->segments->first()->airport->iata_code }}) ke 
                                {{ $flights->segments->last()->airport->city }} ({{ $flights->segments->last()->airport->iata_code }})</p>
                            <p>Langsung</p>
                        </div>
                        <div class="detail-ticket">
                            <p>{{ $flights->segments->first()->airport->iata_code }}</p>
                            <h5>{{ $departureTime->format('H:i') }}</h5>
                        </div>
                        <div class="detail-ticket">
                            <p>{{ $flights->segments->last()->airport->iata_code }}</p>
                            <h5>{{ $arrivalTime->format('H:i') }}</h5>
                        </div>
                        <div class="detail-ticket">
                            <p>Durasi</p>
                            <h5>
                                {{ $duration->h }}h 
                                {{ $duration->i }}m
                            </h5>
                        </div>
                    </div>
                    <div class="ticket-price">
                        <div class="detail-ticket">
                            <h4>Grand Total Biaya</h4>
                            <h4>IDR {{ number_format($finalPrice, 0, ',', ',') }}</h4>
                        </div>
                        <a href="">Detail Pembayaran</a>
                        <p>Harga perjalanan sekali jalan untuk tiap penumpang (sudah termasuk pajak dan biaya)</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        function validateEmail(input) {
            var errorMessage = input.nextElementSibling; // Mengambil elemen span di bawah input

            if (input.value.trim() === "") {
                errorMessage.style.display = "block";
            } else {
                errorMessage.style.display = "none";
            }
        }
        function clearSapa() {
            document.getElementById("sapaan").value = '';
        }
        function toggleDropdown() {
            let menu = document.getElementById("dropdownMenu");
            let drop = document.getElementById("sapa");
            if (menu.classList.contains("show")) {
                menu.classList.remove("show");
                drop.classList.remove("show");
                setTimeout(() => menu.style.display = "none", 200);
            } else {
                menu.style.display = "block";
                setTimeout(() => menu.classList.add("show"), 10);
                setTimeout(() => drop.classList.add("show"), 10);
            }
        }
        function selectItem(value) {
            document.getElementById("sapaan").value = value;
            let menu = document.getElementById("dropdownMenu");
            let items = menu.getElementsByTagName("li");
            let drop = document.getElementById("sapa");
            
            for (let item of items) {
                if (item.innerText === value) {
                    item.classList.add("active");
                } else {
                    item.classList.remove("active");
                }
            }
            
            menu.classList.remove("show");
            drop.classList.remove("show");
            setTimeout(() => menu.style.display = "none", 200);
        }
    </script>
@endsection

<!-- FOOTER -->
@section('footer')
    @include('flights.footer')
@endsection