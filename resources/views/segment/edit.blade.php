@extends('frontend.lay_dash')
@section('content')
    <div class="main-content">
        <div class="airline-mark">
            <p>Flights</p>  
            <a href="{{ route('segment.index') }}">Create</a>
        </div>
        <div class="airline-title">
            <h1>Edit Segments for Flight: {{ $segments->first()->flight->flight_number }}</h1>
        </div>
        <form action="{{ route('segment.update', $segments->first()->flight_id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-box">
                <div class="progress-container">
                    <div class="step progress">
                        <div class="circle">
                            {!! request()->is('segment/create/flight/*') ? '<i class="ri-check-line"></i>' : '✏️' !!}
                        </div>
                        <div class="step-text">Flight Segments</div>
                    </div>
                </div>
                <div class="form-grid">
                    @foreach($segments as $segment)
                        <input type="hidden" name="segment_ids[]" value="{{ $segment->id }}">
                        <div class="form-box segment">
                            <!-- Sequence -->
                            <div class="form-group">
                                <label for="sequence[{{ $segment->id }}]" class="form-label">Sequence <span>*</span></label>
                                <input type="text" id="sequence[{{ $segment->id }}]" name="sequence[{{ $segment->id }}]" class="form-control" readonly value="{{ $segment->sequence }}" required>
                            </div>

                            <!-- Airport -->
                            <div class="form-group">
                                <div class="form-label">Airport <span>*</span></div>
                                <input class="contact-input down" type="text" name="airport[{{ $segment->id }}]" value="{{ $segment->airport->name }}" readonly onclick="toggleDropdown(this)">

                                <!-- Hidden ID -->
                                <input type="hidden" name="airport_id[{{ $segment->id }}]" value="{{ $segment->airport_id }}">

                                <div class="group-icon">
                                    <label onclick="clearInput(this)"><i class="ri-close-line"></i></label>
                                    <label class="sapa" onclick="toggleDropdown(this)"><i class="ri-arrow-drop-down-line"></i></label>
                                </div>
                                <ul class="dropdown-menu">
                                    @foreach($airport as $airports)
                                        <li onclick="selectItem(this)" data-id="{{ $airports->id }}">{{$airports->name}}</li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Date -->
                            <div class="form-group">
                                <label for="duration[{{ $segment->id }}]" class="form-label">Time <span>*</span></label>
                                <input type="datetime-local" id="duration[{{ $segment->id }}]" name="duration[{{ $segment->id }}]" value="{{ $segment->time }}" class="form-control" required>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="button-container">
                    <button type="submit" class="new-airline">Update</button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <a href="{{ route('airport.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
<script>
    function clearSapa() {
            document.getElementById("airline_name").value = '';
    }
    function toggleDropdown(input) {
        // input: elemen input text yang di-click
        let formGroup = input.closest('.form-group');
        let menu = formGroup.querySelector('.dropdown-menu');

        if (menu.classList.contains('show')) {
            menu.classList.remove('show');
            setTimeout(() => menu.style.display = "none", 200);
        } else {
            menu.style.display = "block";
            setTimeout(() => menu.classList.add('show'), 10);
        }
    }
    function selectItem(el) {
        let formGroup = el.closest('.form-group');
        let inputText = formGroup.querySelector('input[type="text"]');
        let inputHidden = formGroup.querySelector('input[type="hidden"]');
        let menu = formGroup.querySelector('.dropdown-menu');

        inputText.value = el.innerText;
        inputHidden.value = el.dataset.id; // PENTING

        menu.classList.remove('show');
        setTimeout(() => menu.style.display = "none", 200);
    }
</script>
@endsection