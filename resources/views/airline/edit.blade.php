@extends('frontend.lay_dash')
@section('content')
    <div class="main-content">
        <div class="airline-mark">
            <p>Airlines</p>
            <a href="{{ route('airlines.index') }}">List</a>
            <a href="{{ route('airlines.edit', $airline->id) }}">Edit</a>
        </div>

        <div class="airline-title">
            <h1>Edit Airlines {{ $airline->code }}</h1>
        </div>

        <form action="{{ route('airlines.update', $airline->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <!-- Code -->
                <div class="form-group">
                    <label for="code" class="form-label">Code <span>*</span></label>
                    <input type="text" id="code" name="code" class="form-control" value="{{ $airline->code }}" required>
                </div>

                <!-- Name -->
                <div class="form-group">
                    <label for="logo" class="form-label">Logo <span>*</span></label>
                    <input type="text" id="logo" name="logo" class="form-control" value="{{ $airline->logo }}" required>
                </div>

                <!-- Logo -->
                <div class="form-group">
                    <label for="name" class="form-label">Name <span>*</span></label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ $airline->name }}" required>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <button type="submit" class="new-airline">Save</button>
                <a href="{{ route('airlines.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection