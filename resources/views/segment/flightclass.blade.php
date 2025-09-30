@extends('frontend.lay_dash')
@section('content')
    <div class="main-content">
        <div class="airline-mark">
            <p>Flights</p>  
            <a href="{{ route('segment.create') }}">Information</a>
            <a href="{{ route('segment.flightsegment') }}">Segments</a>
        </div>
        <div class="airline-title">
            <h1>Create Flight</h1>
        </div>
        <form action="{{ route('segment.store') }}" method="POST">
            @csrf
            <input type="hidden" name="flight_id" value="{{ $flightid }}">
            <div class="form-box">
                <div class="progress-container">
                    <div class="step active">
                        <div class="circle">
                            {!! request()->is('segment/create/*') ? '<i class="ri-check-line"></i>' : '1' !!}
                        </div>
                        <div class="step-text">Flight Information</div>
                    </div>
                    <div class="step active">
                        <div class="circle">
                            {!! request()->is('segment/create/flight/*') ? '<i class="ri-check-line"></i>' : '2' !!}
                        </div>
                        <div class="step-text">Flight Segments</div>
                    </div>
                    <div class="step progress">
                        <div class="circle">3</div>
                        <div class="step-text">Flight Class</div>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-box segment">
                        <!-- Sequence -->
                        <div class="form-group">
                            <label for="class-type" class="form-label">Class Type <span>*</span></label>
                            <input type="text" id="class-type" name="class-type" class="form-control" readonly value="Economy Class" required>
                        </div>

                        <!-- Price -->
                        <div class="form-group">
                            <label for="price-economy" class="form-label">Price <span>*</span></label>
                            <input type="number" id="price-economy" name="price-economy" class="form-control" required>
                        </div>

                        <!-- Total Seats -->
                        <div class="form-group">
                            <label for="seat-economy" class="form-label">Total Seats <span>*</span></label>
                            <input type="number" id="seat-economy" name="seat-economy" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-box segment">
                        <!-- Sequence -->
                        <div class="form-group">
                            <label for="class-type" class="form-label">Class Type <span>*</span></label>
                            <input type="text" id="class-type" name="class-type" class="form-control" readonly value="Business Class" required>
                        </div>

                        <!-- Price -->
                        <div class="form-group">
                            <label for="price-business" class="form-label">Price <span>*</span></label>
                            <input type="number" id="price-business" name="price-business" class="form-control" required>
                        </div>

                        <!-- Total Seats -->
                        <div class="form-group">
                            <label for="seat-business" class="form-label">Total Seats <span>*</span></label>
                            <input type="number" id="seat-business" name="seat-business" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-box segment">
                        <!-- Sequence -->
                        <div class="form-group">
                            <label for="class-type" class="form-label">Class Type <span>*</span></label>
                            <input type="text" id="class-type" name="class-type" class="form-control" readonly value="First Class" required>
                        </div>

                        <!-- Price -->
                        <div class="form-group">
                            <label for="price-first" class="form-label">Price <span>*</span></label>
                            <input type="number" id="price-first" name="price-first" class="form-control" required>
                        </div>

                        <!-- Total Seats -->
                        <div class="form-group">
                            <label for="seat-first" class="form-label">Total Seats <span>*</span></label>
                            <input type="number" id="seat-first" name="seat-first" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="button-container">
                    <button type="submit" class="new-airline">Create</button>
                    <button type="button" id="auto-input" class="new-airline">Auto Input</button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <a href="{{ route('segment.flightsegment') }}" class="btn btn-light">Return</a>
            </div>
        </form>
    </div>
</div>
<script>
    const btnAuto = document.getElementById('auto-input');
    btnAuto.addEventListener('click', function() {
        let priceEconomy = document.getElementById('price-economy');
        let priceBusiness = document.getElementById('price-business');
        let priceFirst = document.getElementById('price-first');

        let seatEconomy = document.getElementById('seat-economy');
        let seatBusiness = document.getElementById('seat-business');
        let seatFirst = document.getElementById('seat-first');

        priceEconomy.value = '1600000';
        priceBusiness.value = '5600000';
        priceFirst.value = '10600000';

        seatEconomy.value = '48';
        seatBusiness.value = '16';
        seatFirst.value = '8';

        Swal.fire({
            toast: true,
            position: 'bottom-start',
            icon: 'success',
            title: 'Auto input succesfull!',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })
    });
    function toggleDropdown(input) {
        let wrapper = input.closest('.form-group');
        let menu = wrapper.querySelector('.dropdown-menu');
        menu.classList.toggle('show');
    }

    function selectItem(item) {
        let menu = item.closest('.dropdown-menu');
        let wrapper = menu.closest('.form-group');
        let input = wrapper.querySelector('input');
        let hiddenInput = wrapper.querySelector('input[type="hidden"]');

        input.value = item.textContent.trim();
        hiddenInput.value = item.dataset.id; // ambil data-id

        // Optional: tanda aktif
        menu.querySelectorAll('li').forEach(li => li.classList.remove('active'));
        item.classList.add('active');

        menu.classList.remove('show');
    }

    function clearInput(btn) {
        let wrapper = btn.closest('.form-group');
        wrapper.querySelector('input.contact-input').value = '';
        wrapper.querySelector('input[type="hidden"]').value = '';
        wrapper.querySelectorAll('li').forEach(li => li.classList.remove('active'));
    }
</script>
@endsection