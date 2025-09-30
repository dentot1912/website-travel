@extends('frontend.lay_dash')
@section('content')
<div class="main-content">
    <div class="airline-mark">
        <p>Flights</p>
        <a href="{{ route('segment.index') }}">List</a>
    </div>
    <div class="airline-title">
        <h1>Flights</h1>
        <a href="{{ route('segment.create') }}" class="new-airline">New flight</a>
    </div>
        <div class="airline-container">
            @if($flightSegments->count() > 0)
                <table class="airline-table">
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Flight number</th>
                            <th>Airline</th>
                            <th>Route & Duration</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $groupedSegments = $flightSegments->groupBy('flight_id');
                        @endphp
                        @foreach($groupedSegments as $flightId => $segments)
                            @php $firstSegment = $segments->first(); @endphp
                            <tr>
                                <td><img src="{{ $firstSegment->flight->airline->logo }}" alt=""></td>
                                <td>{{ $firstSegment->flight->flight_number }}</td>
                                <td>{{ $firstSegment->flight->airline->name ?? 'N/A' }} ({{ $firstSegment->flight->airline->code ?? 'N/A' }})</td>
                                <td>
                                    {{ $firstSegment->airport->iata_code ?? 'N/A' }} - {{ $segments->last()->airport->iata_code ?? 'N/A' }} |
                                    {{ $firstSegment->time ? \Carbon\Carbon::parse($firstSegment->time)->translatedFormat('H:i') : 'N/A' }} - 
                                    {{ $segments->last()->time ? \Carbon\Carbon::parse($segments->last()->time)->translatedFormat('H:i') : 'N/A' }}
                                </td>
                                <td class="action-buttons">
                                    <a href="{{ route('segment.edit', $firstSegment->flight_id) }}" class="edit"><i class="ri-edit-box-line"></i> Edit</a>
                                    <form action="{{ route('segment.destroy', $firstSegment) }}" method="POST" style="display:inline;">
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
                <p>
                    Showing {{ $flightSegments->firstItem() }} to {{ $flightSegments->lastItem() }} of {{ $flightSegments->total() }} results
                </p>

                <div class="pagination">
                    {{ $flightSegments->links('pagination.custom') }}
                </div>
            @else
                 <div class="box-show">
                    <i class="ri-close-line"></i>
                    <h3>No flight right now</h3>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection