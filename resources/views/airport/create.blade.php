@extends('frontend.lay_dash')
@section('content')
    <div class="main-content">
        <div class="airline-mark">
            <p>Airports</p>
            <a href="{{ route('airport.index') }}">List</a>
            <a href="{{ route('airport.create') }}">Create</a>
        </div>

        <div class="airline-title">
            <h1>Create Airports</h1>
        </div>

        <form action="{{ route('airport.store') }}" method="POST">
            @csrf
            <div class="form-box">
                <div class="form-grid">
                    <!-- Code -->
                    <div class="form-group">
                        <label for="iata_code" class="form-label">Iata_Code <span>*</span></label>
                        <input type="text" id="iata_code" name="iata_code" class="form-control" required>
                    </div>

                    <!-- Name -->
                    <div class="form-group">
                        <label for="name" class="form-label">Name <span>*</span></label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>

                    <!-- City -->
                    <div class="form-group">
                        <label for="city" class="form-label">City <span>*</span></label>
                        <input type="text" id="city" name="city" class="form-control" required>
                    </div>

                    <!-- Country -->
                    <div class="form-group">
                        <label for="country" class="form-label">Country <span>*</span></label>
                        <input type="text" id="country" name="country" class="form-control" required>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <button type="submit" class="new-airline">Create</button>
                <button type="submit" name="create_another" class="btn btn-secondary">Create & create another</button>
                <a href="{{ route('airport.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection