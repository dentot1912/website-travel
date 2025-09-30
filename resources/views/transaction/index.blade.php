@extends('frontend.lay_dash')
@section('content')
<div class="main-content">
    <div class="airline-mark">
        <p>Transactions</p>
        <a href="{{ route('transaction.index') }}">History</a>
    </div>
    <div class="main-content">
        <h1>Transactions</h1>
            <div class="stats">
            <div class="card">
                <p>Total Transactions</p>
                <h3>{{ $transaction->total() }}</h3>
            </div>
           <div class="card">
                <p>Total Amount (Pending)</p>
                <h3>Rp. {{ number_format($totalPendingAmount, 0, ',', '.') }}</h3>
            </div>
            <div class="card">
                <p>Total Amount (Paid)</p>
                <h3>Rp. {{ number_format($totalPaidAmount, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
        <div class="airline-container">
            @if($transaction->count() > 0)
                <table class="airline-table">
                    <thead>
                        <tr>
                            <th>Route & Duration</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Subtotal</th>
                            <th>Grandtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction as $trx)
                            <tr>
                                <td>
                                    {{ $trx->flight->segments->first()->airport->iata_code }} | {{ $trx->flight->segments->last()->airport->iata_code }} 
                                    & {{ \Carbon\Carbon::parse($trx->flight->segments->first()->time)->format('H:i') }} -> {{ \Carbon\Carbon::parse($trx->flight->segments->last()->time)->format('H:i') }}
                                </td>
                                <td>{{ Str::title($trx->name) }}</td>
                                @php
                                    $email = $trx->email;
                                    $parts = explode('@', $email);
                                    $prefix = Str::substr($parts[0], 0, 3);

                                    $phone = $trx->phone;
                                    $start = Str::substr($phone, 0, 4); // 3 digit awal
                                    $end = Str::substr($phone, -2);     // 2 digit akhir
                                    $maskedLength = Str::length($phone) - 5;
                                    $masked = str_repeat('*', $maskedLength);
                                @endphp
                                <td>{{ $prefix . '*****@' . $parts[1] }}</td>
                                <td>{{ $start . $masked . $end }}</td>
                               <td>
                                    @php
                                        $status = strtolower($trx->payment_status);
                                        $bgColor  = match($status) {
                                            'failed' => 'background: #f87171; color: white;',  // merah
                                            'pending' => 'background: #facc15; color: white;', // kuning
                                            'paid' => 'background: #34d399; color: white;', // hijau
                                            default => 'background: #e5e7eb; color: black;',   // abu (default)
                                        };
                                    @endphp

                                    <span style="{{ $bgColor }} user-select:none; border-radius: 16px; border-top-left-radius: 2px; font-size: 12px; width: fit-content; padding: 4px 8px;">
                                        {{ Str::title($trx->payment_status) }}
                                    </span>
                                </td>
                                <td>Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($trx->grandtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                    </tbody>
                </table>
                <p>
                    Showing {{ $transaction->firstItem() }} to {{ $transaction->lastItem() }} of {{ $transaction->total() }} results
                </p>
                <div class="pagination">
                    {{ $transaction->links('pagination.custom') }}
                </div>
            @else
                 <div class="box-show">
                    <i class="ri-close-line"></i>
                    <h3>No transaction</h3>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection