@extends('frontend.lay_dash')
@section('content')
    <div class="main-content">
        <div class="airline-mark">
            <p>Promo Codes</p>  
            <a href="{{ route('promo.index') }}">List</a>
        </div>
        <div class="airline-title">
            <h1>Edit Promo</h1>
        </div>
        <form action="{{ route('promo.update', $promo->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-box">
                <div class="form-grid">
                    <!-- Code -->
                    <div class="form-group">
                        <label for="code" class="form-label">Code <span>*</span></label>
                        <input type="text" id="code" name="code" class="form-control" value="{{ $promo->code }}" required>
                    </div>

                    <!-- Discount -->
                    <div class="form-group">
                        <label for="discount" class="form-label">Discount <span>*</span></label>
                        <input type="number" id="discount" name="discount" class="form-control" value="{{ $promo->discount }}" required>
                    </div>

                    <!-- Discount Type -->
                    <div class="form-group">
                        <div class="form-label">Discount Type <span>*</span></div>
                        <input class="contact-input down" type="text" name="discount_type" readonly value="{{ $promo->discount_type }}" onclick="toggleDropdown(this)">
                        <ul class="dropdown-menu">
                            <li onclick="selectItem(this)">Fixed</li>
                            <li onclick="selectItem(this)">Percentage</li>
                        </ul>
                    </div>
                </div>
                <div class="button-container">
                    <button type="submit" class="new-airline">Update</button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <a href="{{ route('promo.index') }}" class="btn btn-light">Return</a>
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

        input.value = item.textContent.trim();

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