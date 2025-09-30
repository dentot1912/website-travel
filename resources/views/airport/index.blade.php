@extends('frontend.lay_dash')
@section('content')
<div class="viewBox">
    <div class="airline-details" id="viewBox">
        <button class="close-btn" onclick="closeView()"><i class="ri-close-fill"></i></button>
        <div class="main-box">
            <h1>Airport Information</h1>
            <div class="airline-box">
                <div class="airline-text">
                    <h4>Bandara:</h4>
                    <p id="name-airport"></p>
                </div>
                <div class="airline-text">
                    <h4>IataCode:</h4>
                    <p id="code-airport"></p>
                </div>
            </div>
            <div class="airline-box">
                <div class="airline-text">
                    <h4>Country:</h4>
                    <p id="country-airport"></p>
                </div>
                <div class="airline-text">
                    <h4>City:</h4>
                    <p id="city-airport"></p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="main-content">
    <div class="airline-mark">
        <p>Airports</p>
        <a href="{{ route('airport.index') }}">List</a>
    </div>
    <div class="airline-title">
        <h1>Airports</h1>
        <a href="{{ route('airport.create') }}" class="new-airline">New airport</a>
    </div>
        <div class="airline-container">
            @if($airport->count() > 0)
                <table class="airline-table">
                    <thead>
                        <tr>
                            <th>Iata_Code</th>
                            <th>Name</th>
                            <th>City</th>
                            <th>Country</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($airport as $airports)
                            <tr>
                                <td>{{ $airports->iata_code }}</td>
                                <td>{{ $airports->name }}</td>
                                <td>{{ $airports->city }}</td>
                                <td>{{ $airports->country }}</td>
                                <td class="action-buttons">
                                    <a onClick="viewAirports(this)" class="view"
                                        data-code="{{ $airports->iata_code }}"
                                        data-name="{{ $airports->name }}"
                                        data-city="{{ $airports->city }}"
                                        data-country="{{ $airports->country }}">
                                        <i class="ri-eye-line"></i> View
                                    </a>
                                    <a href="{{ route('airport.edit', $airports->id) }}" class="edit"><i class="ri-edit-box-line"></i> Edit</a>
                                    <form action="{{ route('airport.destroy', $airports->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="delete" onclick="confirmDelete(this)">
                                            <i class="ri-delete-bin-line"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p>Showing 1 to 3 of {{ $airport->count() }} results</p>
            @else
                 <div class="box-show">
                    <i class="ri-close-line"></i>
                    <h3>No airports</h3>
                </div>
            @endif
        </div>
    </div>
</div>
<script>
    function viewAirports(el) {
        const viewBox = document.getElementById('viewBox');
        viewBox.classList.toggle('active');
        document.getElementById('overlay').style.display = 'block';

        const name = el.getAttribute('data-name');
        const code = el.getAttribute('data-code');
        const city = el.getAttribute('data-city');
        const country = el.getAttribute('data-country');

        document.getElementById('name-airport').textContent = name;
        document.getElementById('code-airport').textContent = code;
        document.getElementById('country-airport').textContent = country; 
        document.getElementById('city-airport').textContent = city; 
    }
</script>
@endsection