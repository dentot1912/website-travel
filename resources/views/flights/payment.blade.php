<!-- NAV -->
@extends('flights.navbar')

<!-- CSS -->
@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/ticket-payment.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
@endpush

<!-- CONTENT -->
@section('content')
    <div id="overlay" onClick="closeView()" class="overlay"></div>
    <div class="viewBox">
        <div class="confirm-details" id="viewBox">
            <input type="hidden" id="transaction_id" value="{{ $paymentData['transaction_id'] }}">
            <h1>Nilai Pembayaran</h1>
            <p>Jumlah Pembayaran: IDR <b>{{ number_format($paymentData['price'], 0, ',', ',') }}</b></p>
            <p>Dengan melakukan klik Konfirmasi & Bayar, Saya telah menyetujui harga beserta seluruh syarat dan ketentuan yang berlaku, termasuk kebijakan pembatalan dan pengembalian dana </p>
            <button id="payButton" class="close-btn confirm" onclick="payTicket()">Konfirmasi & Bayar</button>
            <button class="close-btn" onclick="closeView()">Batal</button>
        </div>
    </div>
    <div class="viewSucces" id="successContainer">
        <div class="success-container">
            <div class="circle-succes">
                <svg viewBox="0 0 52 52">
                    <path class="checkmark" d="M14 27 L22 35 L38 19" />
                </svg>
            </div>
            <div class="message">
                <h1>Pembayaran Berhasil!</h1>
                <p>24 Nov 2025.12:54:59 WIB</p>
                <div class="line"></div>
            </div>
        </div>
    </div>
    <section class="main-section">
        <div class="container">
            <a>Transaksi akan hangus dalam <span id="expired-transaction">00:30:00</span></a>
            <div class="menu-transaction">
                <div class="left-menu">
                    <div class="card">
                        <h2>Payment Method</h2>
                    </div>
                    <div class="card">
                        <h3>Instant Payment</h3>
                        <ul>
                            <li class="payment-list">
                                <div class="payment-content">
                                    <h4>AlloBank</h4>
                                    <div class="payment-image">
                                        <img src="{{ asset('frontend/assets/allo-bank-og-wa.png') }}" alt="">
                                        <i class="ri-arrow-right-s-line"></i>
                                    </div>
                                </div>
                                <div class="dropdown-content">
                                    <div class="card-text payment">
                                        <h5>Cara Pembayaran Menggunakan AlloBank</h5>
                                        <p><span>1</span>Pastikan saldo anda mencukupi sebelum melakukan pembayaran</p>
                                        <p><span>2</span>Masukkan no hp anda</p>
                                        <h6>Nomor HP</h6>
                                        <input type="text" placeholder="0812 3456 7890">
                                        <p class="alert">Transaksi akan dibatalkan apabila pembayaran tidak dilakukan dalam waktu transaksi yang telah ditentukan</p>
                                    </div>
                                </div>
                            </li>
                            <li class="payment-list">
                                <div class="payment-content">
                                    <h4>Doku Qris</h4>
                                    <div class="payment-image">
                                        <img src="{{ asset('frontend/assets/doku.png') }}" alt="">
                                        <i class="ri-arrow-right-s-line"></i>
                                    </div>
                                </div>
                                <div class="dropdown-content">
                                    <div class="card-text payment">
                                        <h5>Cara Pembayaran Menggunakan Doku Qris</h5>
                                        <p><span>1</span>Pastikan Anda telah memiliki akun Doku Qris dan mempunyai saldo yang cukup untuk menyelesaikan transaksi.</p>
                                        <p><span>2</span>Transaksi akan diselesaikan di aplikasi Doku Qris, silahkan lanjutkan dengan menekan tombol Lanjutkan</p>
                                        <p class="alert">Transaksi akan dibatalkan apabila pembayaran tidak dilakukan dalam waktu transaksi yang telah ditentukan</p>
                                    </div>
                                </div>
                            </li>
                            <li class="payment-list">
                                <div class="payment-content">
                                    <h4>Doku Payment</h4>
                                    <div class="payment-image">
                                        <img src="{{ asset('frontend/assets/doku.png') }}" alt="">
                                        <i class="ri-arrow-right-s-line"></i>
                                    </div>
                                </div>
                                <div class="dropdown-content">
                                    <div class="card-text payment">
                                        <h5>Cara Pembayaran Menggunakan Doku Payment</h5>
                                        <p><span>1</span>Pastikan Anda telah memiliki akun Doku Wallet dan mempunyai saldo yang cukup untuk menyelesaikan transaksi.</p>
                                        <p><span>2</span>Transaksi akan diselesaikan di aplikasi Doku Wallet, silahkan lanjutkan dengan menekan tombol Lanjutkan</p>
                                        <p class="alert">Transaksi akan dibatalkan apabila pembayaran tidak dilakukan dalam waktu transaksi yang telah ditentukan</p>
                                    </div>
                                </div>
                            </li>
                            <li class="payment-list">
                                <div class="payment-content">
                                    <h4>Shoope Pay</h4>
                                    <div class="payment-image">
                                        <img src="{{ asset('frontend/assets/shoopepay.png') }}" alt="">
                                        <i class="ri-arrow-right-s-line"></i>
                                    </div>
                                </div>
                                <div class="dropdown-content">
                                    <div class="card-text payment">
                                        <h5>Cara Pembayaran Menggunakan Shoope Pay</h5>
                                        <p><span>1</span>Pastikan Anda telah memiliki akun ShopeePay dan mempunyai saldo yang cukup untuk menyelesaikan transaksi.</p>
                                        <p><span>2</span>Transaksi akan diselesaikan di aplikasi ShopeePay, silahkan lanjutkan dengan menekan tombol Lanjutkan</p>
                                        <p class="alert">Transaksi akan dibatalkan apabila pembayaran tidak dilakukan dalam waktu transaksi yang telah ditentukan</p>
                                    </div>
                                </div>
                            </li>
                            <li class="payment-list">
                                <div class="payment-content">
                                    <h4>BRI</h4>
                                    <div class="payment-image">
                                        <img src="{{ asset('frontend/assets/bri.png') }}" alt="">
                                        <i class="ri-arrow-right-s-line"></i>
                                    </div>
                                </div>
                                <div class="dropdown-content">
                                    <div class="card-text payment">
                                        <h5>Cara Pembayaran Menggunakan BRI VA</h5>
                                        <p><span>1</span>Pastikan anda telah memiliki rekening BRI dan saldo yang cukup untuk menyelesaikan transaksi</p>
                                        <p><span>2</span>Transaksi akan di selesaikan di website BRI, Aplikasi Mobile Banking BRI ataupun ATM BRI. </p>
                                        <p class="alert">Transaksi akan dibatalkan apabila pembayaran tidak dilakukan dalam waktu transaksi yang telah ditentukan</p>
                                    </div>
                                </div>
                            </li>
                            <li class="payment-list">
                                <div class="payment-content">
                                    <h4>BCA</h4>
                                    <div class="payment-image">
                                        <img src="{{ asset('frontend/assets/bca.png') }}" alt="">
                                        <i class="ri-arrow-right-s-line"></i>
                                    </div>
                                </div>
                                <div class="dropdown-content">
                                    <div class="card-text payment">
                                        <h5>Cara Pembayaran Menggunakan BCA VA</h5>
                                        <p><span>1</span>Pastikan anda telah memiliki rekening BCA dan saldo yang cukup untuk menyelesaikan transaksi</p>
                                        <p><span>2</span>Transaksi akan di selesaikan di website BCA, Aplikasi Mobile Banking BCA ataupun ATM BCA. </p>
                                        <p class="alert">Transaksi akan dibatalkan apabila pembayaran tidak dilakukan dalam waktu transaksi yang telah ditentukan</p>
                                    </div>
                                </div>
                            </li>
                            <li class="payment-list">
                                <div class="payment-content">
                                    <h4>Mandiri</h4>
                                    <div class="payment-image">
                                        <img src="{{ asset('frontend/assets/mandiri.png') }}" alt="">
                                        <i class="ri-arrow-right-s-line"></i>
                                    </div>
                                </div>
                                <div class="dropdown-content">
                                    <div class="card-text payment">
                                        <h5>Cara Pembayaran Menggunakan Mandiri VA</h5>
                                        <p><span>1</span>Pastikan anda telah memiliki rekening Mandiri dan saldo yang cukup untuk menyelesaikan transaksi</p>
                                        <p><span>2</span>Transaksi akan di selesaikan di website Mandiri, Aplikasi Mobile Banking Mandiri ataupun ATM Mandiri.</p>
                                        <p class="alert">Transaksi akan dibatalkan apabila pembayaran tidak dilakukan dalam waktu transaksi yang telah ditentukan</p>
                                    </div>
                                </div>
                            </li>
                            <li class="payment-list">
                                <div class="payment-content">
                                    <h4>OVO</h4>
                                    <div class="payment-image">
                                        <img src="{{ asset('frontend/assets/OVO.png') }}" alt="">
                                        <i class="ri-arrow-right-s-line"></i>
                                    </div>
                                </div>
                                <div class="dropdown-content">
                                    <div class="card-text payment">
                                        <h5>Cara Pembayaran Menggunakan OVO</h5>
                                        <p><span>1</span>Segera selesaikan pembayaran di aplikasi OVO</p>
                                        <p><span>2</span>Klik notifikasi yang dikirimkan oleh OVO lalu klik tombol "Bayar"</p>
                                        <p><span>3</span>Atau buka aplikasi OVO, lalu klik menu inbox</p>
                                        <p><span>4</span>Klik notifikasi konfirmasi pembayaran</p>
                                        <p><span>5</span>Klik tombol "Bayar"</p>
                                        <p><span>6</span>Selesaikan pembayaran sebelum kadaluarsa</p>
                                        <h6>Nomor HP</h6>
                                        <input type="text" placeholder="0812 3456 7890">
                                        <p class="alert">Transaksi akan dibatalkan apabila pembayaran tidak dilakukan dalam waktu transaksi yang telah ditentukan</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="right-menu">
                    <div class="card detail">
                        <h2>Hi, {{ Str::title($reviewData['namadepan']) }} {{ Str::title($reviewData['namabelakang']) }}!</h2>
                        <i class="ri-user-line"></i>
                    </div>
                    <div class="card voucher">
                        <h2>Voucher</h2>
                        @if (!empty($promoCode))
                            <button type="submit">Promo Digunakan ✔️</button>
                        @else
                            <input type="text" placeholder="Masukkan 8 Digit Kode Voucher">
                            <button type="submit">Gunakan</button>
                        @endif
                    </div>
                    <div class="card voucher">
                        <h2>Pemesanan Anda</h2>
                        <div class="card-text">
                            <h4>1 WISATAWAN</h4>
                            <p>1 Dewasa</p>
                        </div>
                        <div class="card-text">
                            <h4>{{ \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F') }}</h4>
                            <p>{{ $paymentData['totime'] }} {{ $paymentData['from'] }} ({{ $paymentData['fromcode'] }})</p>
                            <p>{{ $paymentData['fromtime'] }} {{ $paymentData['to'] }} ({{ $paymentData['tocode'] }})</p>
                        </div>
                        <div class="card-text">
                            <h4>Rincian Biaya</h4>
                            <p>Total untuk semua penumpang (termasuk pajak dan biaya)</p>
                        </div>
                        <button onClick="viewConfirm()" type="submit">Lanjutkan Pembayaran</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        function dropShow(element) {
            const isExpanded = element.classList.contains("expanded");

            document.querySelectorAll(".payment-list").forEach((el) => {
                el.classList.remove("expanded");
            });

            if (!isExpanded) {
                element.classList.add("expanded");
            }
        }

        function closeView() {
            const viewBox = document.getElementById('viewBox');
            viewBox.classList.remove('active');
            document.getElementById('overlay').style.display = 'none';
        }

        function viewConfirm(el) {
            const viewBox = document.getElementById('viewBox');
            viewBox.classList.toggle('active');
            document.getElementById('overlay').style.display = 'block';
        }

        document.querySelectorAll(".payment-content").forEach(content => {
            content.addEventListener("click", function () {
                const parent = this.closest(".payment-list");
                dropShow(parent);
            });
        });

        document.addEventListener("click", function (e) {
            const clickedInput = e.target.tagName === "INPUT";
            const clickedButton = e.target.tagName === "BUTTON";
            const insideDropdown = e.target.closest(".payment-list");

            if (!insideDropdown && !clickedInput && !clickedButton) {
                document.querySelectorAll(".payment-list").forEach((el) => {
                    el.classList.remove("expanded");
                });
            }
        });
        
        const TIMER_DURATION = 30 * 60 * 1000; // 30 menit dalam milidetik
        const STORAGE_KEY = 'timer_end_time';

        function startTimer(duration) {
            const endTime = Date.now() + duration;
            localStorage.setItem(STORAGE_KEY, endTime);
            updateTimer();
        }

        function updateTimer() {
            const timerElement = document.getElementById('expired-transaction');
            const endTime = localStorage.getItem(STORAGE_KEY);

            if (!endTime) {
                startTimer(TIMER_DURATION);
                return;
            }

            const interval = setInterval(() => {
            const remaining = endTime - Date.now();

            if (remaining <= 0) {
                clearInterval(interval);
                timerElement.textContent = '00:00';
                localStorage.removeItem(STORAGE_KEY);
                return;
                }

                const minutes = Math.floor(remaining / 60000);
                const seconds = Math.floor((remaining % 60000) / 1000);

                timerElement.textContent = 
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }, 1000);
        }

        // Mulai / lanjutkan timer saat halaman di-load
        if (!localStorage.getItem(STORAGE_KEY)) {
            startTimer(TIMER_DURATION);
        } else {
            updateTimer();
        }
    </script>
    <script>
    // Simpan CSRF token dan endTimeKey secara aman
    const csrfToken = @json(csrf_token());
    const endTimeKey = 'yourEndTimeKey'; // Ganti dengan key yang benar jika kamu pakai localStorage

    function payTicket() {
        const id = document.getElementById('transaction_id').value;
        const viewBox = document.getElementById('viewBox');
        viewBox.classList.remove('active');
        document.getElementById('overlay').style.display = 'none';

        // Disable tombol & tampilkan loading
        document.getElementById("loadingScreen").classList.remove("hide");
        document.getElementById("loadtext").textContent = "Memproses Pembayaran...";

        fetch(`/booking/update/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ status: 'paid' })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            document.getElementById("loadingScreen").classList.add("hide");
            document.getElementById("successContainer").classList.add("show");

            setTimeout(() => {
            localStorage.removeItem(endTimeKey);
            window.location.href = "{{ route('frontend.index') }}";
            }, 5000);
        })
        .catch(error => {
            console.error('Pembayaran gagal:', error);
            document.getElementById("loadtext").textContent = "Gagal melakukan pembayaran!";
            setTimeout(() => {
                localStorage.removeItem(endTimeKey);
                window.location.href = "{{ route('frontend.index') }}";
            }, 5000);
        });
    }

    // Cegah tombol kembali (back button)
    window.addEventListener('popstate', function () {
        // Redirect ke halaman utama kalau user tekan Back
        window.location.href = "{{ route('frontend.index') }}";
    });

    // Dorong state awal agar popstate bisa dipicu
    history.pushState(null, '', location.href);
</script>

@endsection

<!-- FOOTER -->
@section('footer')
    @include('flights.footer')
@endsection