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
        <form action="{{ route('segment.flightclass') }}" method="POST">
            @csrf
            <input type="hidden" name="flight_id" value="{{ $flight->id }}">
            <div class="form-box">
                <div class="progress-container">
                    <div class="step active">
                        <div class="circle">
                            {!! request()->is('segment/create/*') ? '<i class="ri-check-line"></i>' : '1' !!}
                        </div>
                        <div class="step-text">Flight Information</div>
                    </div>
                    <div class="step progress">
                        <div class="circle">
                            {!! request()->is('segment/create/flight/*') ? '<i class="ri-check-line"></i>' : '2' !!}
                        </div>
                        <div class="step-text">Flight Segments</div>
                    </div>
                    <div class="step">
                        <div class="circle">
                            {!! request()->is('segment/create/flight/class') ? '<i class="ri-check-line"></i>' : '3' !!}
                        </div>
                        <div class="step-text">Flight Class</div>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-box segment">
                        <!-- Sequence -->
                        <div class="form-group">
                            <label for="sequence" class="form-label">Sequence <span>*</span></label>
                            <input type="text" id="sequence" name="sequence" class="form-control" readonly value="1" required>
                        </div>

                        <!-- Airport -->
                        <div class="form-group">
                            <div class="form-label">Airport <span>*</span></div>
                            <input class="contact-input down" type="text" name="airport" readonly onclick="toggleDropdown(this)">

                            <!-- Hidden ID -->
                            <input type="hidden" name="airport_id">

                            <div class="group-icon">
                                <label onclick="clearInput(this)"><i class="ri-close-line"></i></label>
                                <label class="sapa" onclick="toggleDropdown(this.previousElementSibling)"><i class="ri-arrow-drop-down-line"></i></label>
                            </div>
                            <ul class="dropdown-menu">
                                @foreach($airport as $airports)
                                    <li onclick="selectItem(this)" data-id="{{ $airports->id }}">{{$airports->name}}</li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Date -->
                        <div class="form-group">
                            <label for="duration" class="form-label">Time <span>*</span></label>
                            <input type="datetime-local" id="duration" name="duration" class="form-control" required>
                        </div>
                    </div>

                    <div class="form-box segment">
                        <!-- Sequence -->
                        <div class="form-group">
                            <label for="sequence2" class="form-label">Sequence <span>*</span></label>
                            <input type="text" id="sequence2" name="sequence2" class="form-control" readonly value="2" required>
                        </div>

                        <!-- Airport -->
                        <div class="form-group">
                            <div class="form-label">Airport <span>*</span></div>
                            <input class="contact-input down" type="text" name="airport2" readonly onclick="toggleDropdown(this)">
                            
                            <!-- Hidden ID -->
                            <input type="hidden" name="airport_id2">

                            <div class="group-icon">
                                <label onclick="clearInput(this)"><i class="ri-close-line"></i></label>
                                <label class="sapa" onclick="toggleDropdown(this.previousElementSibling)"><i class="ri-arrow-drop-down-line"></i></label>
                            </div>
                            <ul class="dropdown-menu">
                                @foreach($airport as $airports)
                                    <li onclick="selectItem(this)" data-id="{{ $airports->id }}">{{$airports->name}}</li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Date -->
                        <div class="form-group">
                            <label for="duration2" class="form-label">Time <span>*</span></label>
                            <input type="datetime-local" id="duration2" name="duration2" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="button-container">
                    <button type="submit" class="new-airline">Next</button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <a href="{{ route('segment.create') }}" class="btn btn-light">Return</a>
            </div>
        </form>
    </div>
</div>
<script>
    function toggleDropdown(input) {
        let wrapper = input.closest('.form-group');
        let menu = wrapper.querySelector('.dropdown-menu');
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