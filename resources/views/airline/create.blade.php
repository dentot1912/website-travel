@extends('frontend.lay_dash')
@section('content')
    <div class="main-content">
        <div class="airline-mark">
            <p>Airlines</p>
            <a href="{{ route('airlines.index') }}">List</a>
            <a href="{{ route('airlines.create') }}">Create</a>
        </div>

        <div class="airline-title">
            <h1>Create Airlines</h1>
        </div>

        <form action="{{ route('airlines.store') }}" method="POST">
            @csrf
            <div class="form-box">
                <div class="form-grid">
                    <!-- Code -->
                    <div class="form-group">
                        <label for="code" class="form-label">Code <span>*</span></label>
                        <input type="text" id="code" name="code" class="form-control" maxlenght="10" value="{{ old('code') }}" required>
                    </div>

                    <!-- Name -->
                    <div class="form-group">
                        <label for="logo" class="form-label">Logo <span>*</span></label>
                        <input type="text" id="logo" name="logo" class="form-control" required>
                    </div>

                    <!-- Logo -->
                    <div class="form-group">
                        <label for="name" class="form-label">Name <span>*</span></label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <button type="submit" class="new-airline">Create</button>
                <button type="submit" name="create_another" class="btn btn-secondary">Create & create another</button>
                <a href="{{ route('airlines.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
<script>
    const codeInput = document.getElementById('code');

    codeInput.addEventListener('input', function() {
        if (this.value.length > 10) {
            this.classList.add('error');
        } else {
            this.classList.remove('error');
        }
    });
</script>
@endsection