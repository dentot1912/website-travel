@extends('frontend.lay_dash')

@section('content')
    <div class="main-content">
        <h1>Dashboard</h1>
        <form action="{{ route('logout') }}" class="card welcome" method="POST">
            @csrf
            <div class="user-info">
                <div class="avatar">A</div>
                <h3>Welcome, {{ Auth::user()->name }}</h3>
            </div>
            <button type="submit" class="sign-out"><i class="ri-logout-box-r-line"></i> Sign out</button>
        </form>
        <div class="stats">
            <div class="card">
                <p>Total Transactions</p>
                <h3>{{ $totalTransactions }}</h3> <!-- Total Transaksi -->
            </div>
            <div class="card">
                <p>Total Amount (Pending)</p>
                <h3>Rp. {{ number_format($totalPendingAmount, 0, ',', '.') }}</h3> <!-- Total Pending Amount -->
            </div>
            <div class="card">
                <p>Total Amount (Paid)</p>
                <h3>Rp. {{ number_format($totalPaidAmount, 0, ',', '.') }}</h3> <!-- Total Paid Amount -->
            </div>
        </div>
        <div class="cardac recent-activity">
            <div class="cardac-header">
                <h3>Recent Activity</h3>
            </div>
            <ul class="activity-list">
                @forelse ($acivity as $activitys)
                    <li class="activity-item">
                        <div class="activity-icon {{ $activitys->type }}">
                            @if ($activitys->type === 'add')
                                <i class="ri-add-line"></i>
                            @elseif ($activitys->type === 'edit')
                                <i class="ri-edit-2-line"></i>
                            @elseif ($activitys->type === 'delete')
                                <i class="ri-delete-bin-line"></i>
                            @else
                                <i class="ri-user-2-line"></i> <!-- Default -->
                            @endif
                        </div>
                        <div class="activity-content">
                            <h5>{{ $activitys->admin }}</h5>
                            <p>{{ $activitys->activity }}</p>
                        </div>
                    </li>
                @empty
                    <li class="activity-item empty">
                        <p>No recent activity.</p>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection