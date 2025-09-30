@extends('frontend.lay_dash')
@section('content')
    <div class="main-content">
        <div class="airline-mark">
            <p>Flights</p>  
            <a href="{{ route('segment.index') }}">Create</a>
        </div>
        <div class="airline-title">
            <h1>Create Flight</h1>
        </div>
        <form action="{{ route('segment.flightsegment') }}" method="POST">
            @csrf
            <div class="form-box">
                <div class="progress-container">
                    <div class="step progress">
                        <div class="circle">
                            {!! request()->is('segment/create/*') ? '<i class="ri-check-line"></i>' : '1' !!}
                        </div>
                        <div class="step-text">Flight Information</div>
                    </div>
                    <div class="step">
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
                    <!-- Flight Number -->
                    <div class="form-group">
                        <label for="flight_number" class="form-label">Flight number <span>*</span></label>
                        <input type="text" id="flight_number" name="flight_number" class="form-control" required>
                    </div>

                    <!-- Airline -->
                    <div class="form-group">
                        <div class="form-label">Airline <span>*</span></div>
                        <input class="contact-input down" type="text" name="airline_name" id="airline_name" readonly onclick="toggleDropdown()">
                        <input type="hidden" name="airline_id" id="airline_id">

                        <div class="group-icon">
                            <label onclick="clearSapa()" for="airline_name"><i class="ri-close-line"></i></label>
                            <label id="sapa" for="airline_name"><i class="ri-arrow-drop-down-line"></i></label>
                        </div>
                        <ul id="dropdownMenu" class="dropdown-menu">
                            @foreach($airline as $airlines)
                                <li onclick="selectItem('{{ $airlines->id }}', '{{ $airlines->name }}')">{{ $airlines->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="button-container">
                    <button type="submit" class="new-airline">Next</button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <a href="{{ route('segment.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
<script>
    function clearSapa() {
            document.getElementById("airline_name").value = '';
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
    function selectItem(id, name) {
        document.getElementById('airline_name').value = name;
        document.getElementById('airline_id').value = id;
        let menu = document.getElementById("dropdownMenu");
        let items = menu.getElementsByTagName("li");
        let drop = document.getElementById("sapa");
        
        for (let item of items) {
            if (item.innerText === name) {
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