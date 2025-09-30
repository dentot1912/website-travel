<!-- NAV -->
@extends('flights.navbar')

<!-- CSS -->
@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/ticket-content.css') }}">
@endpush

<!-- CONTENT -->
@section('content')
    <header>
        <div class="content">
            <a href="{{ route('frontend.index') }}" class="backContent">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <div class="destinationContent">
                @php
                    $flight = $flights->first(); // Ambil flight pertama jika ada
                    
                    if ($flight) {
                        $firstSegment = optional($flight->segments)->first();
                        $lastSegment = optional($flight->segments)->last();
                        
                        // Data keberangkatan
                        $fromCity = optional($firstSegment->airport)->city ?? '-';
                        $fromIata = optional($firstSegment->airport)->iata_code ?? '-';
                        
                        // Data tujuan
                        $toCity = optional($lastSegment->airport)->city ?? '-';
                        $toIata = optional($lastSegment->airport)->iata_code ?? '-';

                        // Tanggal keberangkatan
                        $departureDate = optional($tanggal) 
                            ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F') 
                            : '-';
                    } else {
                        $fromCity = $fromIata = $toCity = $toIata = '-';
                    }
                @endphp 
                <div class="from">
                    <p>Dari</p>
                    <h4>{{ $departure_airport_name }} ({{ $fromIata }})</h4>
                    <p>{{ $fromIata }}</p>
                </div>
                <i class="fa-solid fa-arrow-right"></i>
                <div class="from">
                    <p>Ke</p>
                    <h4>{{ $arrival_airport_name }} ({{ $toIata }})</h4>
                    <p>{{ $toIata }}</p>
                </div>
            </div>
            <div class="mainContent">
                <h4>{{ $tanggal }}</h4>
                <p>Tanggal Keberangkatan</p>
            </div>
            <div class="mainContent">
                <h4>{{ $cabin_class }} Class</h4>
                <p>Penumpang</p>
            </div>
            <div class="changeContent">
                <a href="#">Ubah</a>
            </div>
            <div class="promoContent">
                <img src="https://ibe.garuda-indonesia.com/assets/gacard-86f8172f.png" alt="Promo GarudaMiles">
                <a href="#">Daftar GarudaMiles dan dapatkan penawaran eksklusif</a>
            </div>
        </div>
    </header>
    <section>
        <div class="container">
            <!-- INFORMATION -->
            <div class="info">
                <p>Penerbangan Pergi</p>
                <h4>Informasi Harga</h4>
            </div>
                <h2>
                    {{ $departure_airport_name }} ({{ $fromIata }}) ke 
                    {{ $arrival_airport_name }} ({{ $toIata }}) hari
                    {{ \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F') }}
                </h2>
            
            <!-- DATE -->
            @php
                use Carbon\Carbon;

                // Array untuk nama hari dalam bahasa Indonesia
                $daysIndonesian = [
                    'Sunday' => 'Min',
                    'Monday' => 'Sen',
                    'Tuesday' => 'Sel',
                    'Wednesday' => 'Rab',
                    'Thursday' => 'Kam',
                    'Friday' => 'Jum',
                    'Saturday' => 'Sab',
                ];

                // Ambil tanggal dari input user (jika ada)
                $userInputDate = request('departure_date');

                if ($userInputDate) {
                    $departureDate = Carbon::parse($userInputDate);
                } else {
                    // Ambil data penerbangan pertama jika ada
                    $flight = $flights->first();
                    
                    // Cek apakah `$flight` ada dan memiliki `segments`
                    $firstSegment = $flight && $flight->segments ? $flight->segments->first() : null;
                    
                    // Ambil tanggal dari segment pertama (jika ada), jika tidak, gunakan hari ini
                    $departureDate = isset($tanggal) ? Carbon::parse($tanggal) : Carbon::now();
                }

                // Tanggal awal (3 hari sebelum keberangkatan)
                $startDate = $departureDate->copy()->subDays(3);
                
                // Tanggal akhir (3 hari setelah keberangkatan)
                $endDate = $departureDate->copy()->addDays(3);
            @endphp

            <div class="date-selector">
                <div class="arrow">
                    <p>7 hari sebelumnya</p>
                </div>

                @for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay())
                    @php
                        // Ambil nama hari dari array
                        $dayName = $daysIndonesian[$date->format('l')]; // 'l' = full day name (Sunday, Monday, etc.)
                        
                        // Format tanggal (contoh: "Senin, 14 Feb")
                        $formattedDate = $dayName . ', ' . $date->format('d M');

                        // Contoh harga acak (bisa diganti dengan harga dari database/API)
                        $price = 'IDR ' . number_format(rand(6000, 8000), 0, ',', '.') . 'K';
                        
                        // Cek apakah tanggal ini adalah tanggal keberangkatan yang dipilih user
                        $isSelected = $date->isSameDay($tanggal);
                    @endphp

                    <div class="date-item {{ $isSelected ? 'selected' : '' }}">
                        {{ $formattedDate }}
                        <p>{{ $price }}</p>
                    </div>
                @endfor

                <div class="arrow">
                    <p>7 hari berikutnya</p>
                </div>
            </div>

            <!-- SORTIT -->
            <div class="sortir">
                <div class="label">Sortir dengan</div>
                <div class="button-group">
                    <button class="button active">Jumlah Perhentian</button>
                    <button class="button">Total Durasi</button>
                    <button class="button">Waktu Keberangkatan</button>
                    <button class="button">Waktu Kedatangan</button>
                </div>
                <button class="button-icon"><i class="fas fa-filter"></i> Filter</button>
                <button class="button-icon"><i class="fas fa-info-circle"></i> Lihat Informasi</button>
            </div>

            <!-- TICKET -->
             <div class="card">
                <div class="topCard">
                    <h4>{{ $flights->count() }}  Hasil Pencarian</h4>
                    <p>Harga ditampilkan untuk tiap penumpang</p>
                </div>
                @if ($flights ->isEmpty())
                <div class="mainCard">
                    <div class="contentCard">
                        <p>Tidak ada penerbangan yang tersedia untuk tanggal dan tujuan yang Anda pilih. Silakan coba opsi lain</p>
                    </div>
                @else
                    <div class="mainCard">
                        @foreach ($flights as $flight)
                            @php
                                $departureTime = \Carbon\Carbon::parse($flight->segments->first()->time);
                                $arrivalTime = \Carbon\Carbon::parse($flight->segments->last()->time);
                                $duration = $departureTime->diff($arrivalTime);
                                $selectedClass = $flight->classes->firstWhere('class_type', request('cabin_class'));
                                $price = $selectedClass->price;
                                $discount = 0;

                                if ($promo) {
                                    if ($promo->discount_type == 'percentage') {
                                        $discount = ($price * $promo->discount) / 100;
                                    } else {
                                        $discount = $promo->discount;
                                    }
                                }

                                $finalPrice = $price - $discount;
                            @endphp
                            @if($selectedClass->total_seats != 0)
                                <div class="contentCard">
                                    <div class="destCard">
                                        <div class="desc">
                                            <h3>{{ $departureTime->format('H:i') }}</h3>
                                            <h4>{{ $flight->segments->first()->airport->city }} - {{ $flight->segments->first()->airport->iata_code }}</h4>
                                            <p>{{ $flight->segments->first()->airport->name }}</p>
                                            <a href="">Detail Penerbangan</a>
                                        </div>
                                        <div class="jadwal">
                                            <p>Langsung</p>
                                            <div class="logoJadwal">
                                                <img src="{{ $flight->airline->logo }}" alt="">
                                            </div>
                                            <p>
                                                {{ $duration->h }}h {{ $duration->i }}m
                                            </p>
                                        </div>
                                        <div class="desc">
                                            <h3>{{ $arrivalTime->format('H:i') }}</h3>
                                            <h4>{{ $flight->segments->last()->airport->city }} - {{ $flight->segments->last()->airport->iata_code }}</h4>
                                            <p>{{ $flight->segments->last()->airport->name }}</p>
                                        </div>
                                    </div>
                                    <div class="card-jemb">
                                        <div class="plane">
                                            <h4>{{ $flight->airline->name }} ({{ $flight->airline->code }})</h4>
                                            <p>{{ $flight->airline->name }}</p>
                                            <div class="planeIcon">
                                                <svg class="MuiSvgIcon-root MuiSvgIcon-fontSizeMedium baggage-icon-items css-vubbuv" width="18" height="16" focusable="false" aria-hidden="true" viewBox="0 0 24 24" data-testid="RestaurantIcon"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4"></path></svg>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 21 18" fill="none" class="baggage-icon-items" style="width: 21px; height: 18px;"><path d="M14.0385 5.91699H2.96154C1.60207 5.91699 0.5 6.96166 0.5 8.25033V14.667C0.5 15.9557 1.60207 17.0003 2.96154 17.0003H14.0385C15.3979 17.0003 16.5 15.9557 16.5 14.667V8.25033C16.5 6.96166 15.3979 5.91699 14.0385 5.91699Z" stroke="#484848" stroke-linecap="round" stroke-linejoin="round"></path><path d="M4.80774 17V5.91667M12.1924 17V5.91667M5.42312 5.91667C5.42312 5.14312 5.7473 4.40125 6.32433 3.85427C6.90137 3.30729 7.684 3 8.50005 3C9.3161 3 10.0987 3.30729 10.6758 3.85427C11.2528 4.40125 11.577 5.14312 11.577 5.91667" stroke="#484848" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="15.5" cy="5.5" r="5" fill="#42A6BC" stroke="white"></circle><path d="M15.5 3C15.5829 3 15.6624 3.03292 15.721 3.09153C15.7796 3.15013 15.8125 3.22962 15.8125 3.3125V5.1875H17.6875C17.7704 5.1875 17.8499 5.22042 17.9085 5.27903C17.9671 5.33763 18 5.41712 18 5.5C18 5.58288 17.9671 5.66237 17.9085 5.72097C17.8499 5.77958 17.7704 5.8125 17.6875 5.8125H15.8125V7.6875C15.8125 7.77038 15.7796 7.84987 15.721 7.90847C15.6624 7.96708 15.5829 8 15.5 8C15.4171 8 15.3376 7.96708 15.279 7.90847C15.2204 7.84987 15.1875 7.77038 15.1875 7.6875V5.8125H13.3125C13.2296 5.8125 13.1501 5.77958 13.0915 5.72097C13.0329 5.66237 13 5.58288 13 5.5C13 5.41712 13.0329 5.33763 13.0915 5.27903C13.1501 5.22042 13.2296 5.1875 13.3125 5.1875H15.1875V3.3125C15.1875 3.22962 15.2204 3.15013 15.279 3.09153C15.3376 3.03292 15.4171 3 15.5 3Z" fill="white"></path></svg>
                                                <p>IDR 40,500/kg</p>
                                            </div>
                                        </div>
                                        <form action="{{ route('flights.setDetail') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $flight->id }}">
                                            <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">

                                            <button type="submit" class="ticket">
                                                <div class="judulTicket">
                                                    <div>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 16 16" fill="none" class="badge-icon"><rect width="16" height="16" rx="4" fill="#002F5F"></rect><path d="M9.67083 9.99935L8.00016 9.04102L6.3295 9.99935L6.8335 8.28268L5.29816 7.16602L7.2815 7.05768L8.00016 5.41602L8.71883 7.05768L10.7022 7.16602L9.16683 8.28268M11.7335 7.99935C11.7335 7.77834 11.8318 7.56637 12.0069 7.41009C12.1819 7.25381 12.4193 7.16602 12.6668 7.16602V5.49935C12.6668 5.27834 12.5685 5.06637 12.3935 4.91009C12.2184 4.75381 11.981 4.66602 11.7335 4.66602H4.26683C4.01929 4.66602 3.7819 4.75381 3.60686 4.91009C3.43183 5.06637 3.3335 5.27834 3.3335 5.49935V7.16602C3.58103 7.16602 3.81843 7.25381 3.99346 7.41009C4.1685 7.56637 4.26683 7.77834 4.26683 7.99935C4.26683 8.22036 4.1685 8.43232 3.99346 8.5886C3.81843 8.74488 3.58103 8.83268 3.3335 8.83268V10.4993C3.3335 10.7204 3.43183 10.9323 3.60686 11.0886C3.7819 11.2449 4.01929 11.3327 4.26683 11.3327H11.7335C11.981 11.3327 12.2184 11.2449 12.3935 11.0886C12.5685 10.9323 12.6668 10.7204 12.6668 10.4993V8.83268C12.4193 8.83268 12.1819 8.74488 12.0069 8.5886C11.8318 8.43232 11.7335 8.22036 11.7335 7.99935Z" fill="#FFC535"></path></svg>
                                                        <span>{{ $selectedClass->class_type ?? 'Tidak tersedia' }} Class</span>
                                                    </div>
                                                    <p>Sisa {{ $selectedClass->total_seats ?? '0' }} Kursi</p>
                                                </div>
                                                <div class="mainTicket">
                                                    <input type="hidden" name="finalPrice" value="{{ $finalPrice }}">
                                                    @if($promo)
                                                        <h6>IDR {{ number_format($price ?? 0, 0, ',', '.') }}</h6>
                                                    @else
                                                        <h6>IDR</h6>
                                                    @endif
                                                    <h4>
                                                        {{ number_format($finalPrice ?? 0, 0, ',', '.') }}
                                                        <span>/Pax</span>
                                                    </h4>
                                                    <div class="earnTicket">
                                                        <p>Earn 1,728 miles</p>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M16 8C16 9.05057 15.7931 10.0909 15.391 11.0615C14.989 12.0321 14.3997 12.914 13.6569 13.6569C12.914 14.3997 12.0321 14.989 11.0615 15.391C10.0909 15.7931 9.05057 16 8 16C6.94942 16 5.90914 15.7931 4.93853 15.391C3.96793 14.989 3.08601 14.3997 2.34315 13.6569C1.60028 12.914 1.011 12.0321 0.608964 11.0615C0.206926 10.0909 0 9.05057 0 8C0 5.87827 0.842854 3.84344 2.34315 2.34315C3.84344 0.842854 5.87827 0 8 0C10.1217 0 12.1566 0.842854 13.6569 2.34315C15.1571 3.84344 16 5.87827 16 8ZM4.19467 7.13867L7.528 10.472C7.58993 10.5341 7.6635 10.5833 7.74449 10.617C7.82548 10.6506 7.91231 10.6679 8 10.6679C8.08769 10.6679 8.17452 10.6506 8.25551 10.617C8.3365 10.5833 8.41007 10.5341 8.472 10.472L11.8053 7.13867C11.8673 7.07668 11.9165 7.0031 11.95 6.92211C11.9836 6.84113 12.0008 6.75432 12.0008 6.66667C12.0008 6.57901 11.9836 6.49221 11.95 6.41122C11.9165 6.33024 11.8673 6.25665 11.8053 6.19467C11.6802 6.06948 11.5104 5.99916 11.3333 5.99916C11.2457 5.99916 11.1589 6.01642 11.0779 6.04997C10.9969 6.08351 10.9233 6.13268 10.8613 6.19467L8 9.05733L5.13867 6.19467C5.01348 6.06948 4.8437 5.99916 4.66667 5.99916C4.48963 5.99916 4.31985 6.06948 4.19467 6.19467C4.06948 6.31985 3.99916 6.48963 3.99916 6.66667C3.99916 6.8437 4.06948 7.01348 4.19467 7.13867Z" fill="#0069B3"></path></svg>
                                                    </div>
                                                </div>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection

<!-- FOOTER -->
@section('footer')
    @include('flights.footer')
@endsection