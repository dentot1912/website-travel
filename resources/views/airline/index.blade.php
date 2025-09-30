@extends('frontend.lay_dash')
@section('content')
    <div class="viewBox">
        <div class="airline-details" id="viewBox">
            <button class="close-btn" onclick="closeView()"><i class="ri-close-fill"></i></button>
            <div class="main-box">
                <h1>Airline Information</h1>
                <div class="airline-box">
                    <div class="airline-text">
                        <h4>Nama:</h4>
                        <p id="name-airline"></p>
                    </div>
                    <div class="airline-text">
                        <h4>Code:</h4>
                        <p id="code-airline"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="airline-mark">
            <p>Airlines</p>
            <a href="{{ route('airlines.index') }}">List</a>
        </div>
        <div class="airline-title">
            <h1>Airlines</h1>
            <a href="{{ route('airlines.create') }}" class="new-airline">New airline</a>
        </div>
        <div class="airline-container">
            @if($airline->count() > 0)
                <table class="airline-table">
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($airline as $airlines)
                            <tr>
                                <td><img src="{{ $airlines->logo }}" alt=""></td>
                                <td>{{ $airlines->code }}</td>
                                <td>{{ $airlines->name }}</td>
                                <td class="action-buttons">
                                    <a onClick="viewAirline(this)"
                                        class="view"
                                        data-id="{{ $airlines->id }}"
                                        data-name="{{ $airlines->name }}"
                                        data-code="{{ $airlines->code }}"
                                        data-logo="{{ $airlines->logo }}">
                                        <i class="ri-eye-line"></i> View
                                    </a>

                                    <a href="{{ route('airlines.edit', $airlines->id) }}" class="edit"><i class="ri-edit-box-line"></i> Edit</a>
                                    <form action="{{ route('airlines.destroy', $airlines->id) }}" method="POST" style="display:inline;">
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
                </table>`
                <p>Showing 1 to 3 of {{ $airline->count() }} results</p>
            @else
                <div class="box-show">
                    <i class="ri-close-line"></i>
                    <h3>No airlines</h3>
                </div>
            @endif
        </div>
    </div>
</div>
<script>
    function viewAirline(el) {
        const viewBox = document.getElementById('viewBox');
        viewBox.classList.toggle('active');
        document.getElementById('overlay').style.display = 'block';

        const name = el.getAttribute('data-name');
        const code = el.getAttribute('data-code');
        const logo = el.getAttribute('data-logo');

        document.getElementById('name-airline').textContent = name;
        document.getElementById('code-airline').textContent = code;
        document.getElementById('logo-airline').src = logo; 
    }
</script>
@endsection