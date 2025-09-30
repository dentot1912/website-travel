@extends('frontend.lay_dash')
@section('content')
<div class="main-content">
    <div class="airline-mark">
        <p>Promo Codes</p>
        <a href="{{ route('promo.index') }}">List</a>
    </div>
    <div class="airline-title">
        <h1>Promo Codes</h1>
        <a href="{{ route('promo.create') }}" class="new-airline">New promo</a>
    </div>
        <div class="airline-container">
            @if($promo->count() > 0)
                <table class="airline-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Discount type</th>
                            <th>Discount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($promo as $promos)
                            <tr>
                                <td>{{ $promos->code }}</td>
                                <td>{{ $promos->discount_type }}</td>
                                @if($promos->discount_type == 'percentage')
                                    <td>{{ $promos->discount }}%</td>
                                @else
                                     <td>IDR {{ number_format($promos->discount ?? 0, 0, ',', '.') }}</td>
                                @endif
                               
                                <td class="action-buttons">
                                    <a href="{{ route('promo.edit', $promos->id) }}" class="edit"><i class="ri-edit-box-line"></i> Edit</a>
                                    <form action="{{ route('promo.destroy', $promos->id) }}" method="POST" style="display:inline;">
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
                <p>Showing 1 to 1 of {{ $promo->count() }} results</p>
            @else
                 <div class="box-show">
                    <i class="ri-close-line"></i>
                    <h3>No promo codes</h3>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection