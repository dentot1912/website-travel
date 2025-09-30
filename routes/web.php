<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\AirlineController;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\FacilitiesController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\SegmentController;
use App\Http\Controllers\TransactionContoller;

use Illuminate\Support\Facades\Route;

// Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
// Route::post('booking/passenger', [FlightsController::class, 'show'])->name('flights.detail');
// Route::post('booking/confirmation', [FlightsController::class, 'reviews'])->name('flights.review');

// Route::resource('flights', FlightsController::class);

use App\Models\Airport;
use Illuminate\Http\Request;    
use App\Models\Transaction;
use App\Models\Activity;

Route::get('/api/airports', function (Request $request) {
    $search = $request->query('search');

    $airports = Airport::where('name', 'LIKE', "%{$search}%")
        ->orWhere('iata_code', 'LIKE', "%{$search}%")
        ->orWhere('city', 'LIKE', "%{$search}%")
        ->distinct()
        ->orderBy('city', 'asc')
        ->get();

    return response()->json($airports);
});


Route::get('/', [FlightController::class, 'index'])->name('frontend.index');
Route::get('/flights/search', [FlightController::class, 'searchFlights'])->name('flights.search');
Route::post('/booking/set-detail', [FlightController::class, 'setDetail'])->name('flights.setDetail');
Route::get('/booking/passengers', [FlightController::class, 'showDetail'])->name('flights.detail');
Route::post('/booking/confirmation', [FlightController::class, 'showReview'])->name('flights.review');
Route::post('/booking/payment', [FlightController::class, 'showPayment'])->name('flights.payment');
Route::post('/booking/update/{id}', [FlightController::class, 'markAsPaid']);

Route::get('/dashboard', function () {
    $totalTransactions = Transaction::count();  
    $totalPendingAmount = Transaction::where('payment_status', 'pending')->sum('grandtotal');
    $totalPaidAmount = Transaction::where('payment_status', 'paid')->sum('grandtotal');
    $acivity = Activity::orderBy('id', 'desc')->get();

    return view('dashboard', compact('totalTransactions', 'totalPendingAmount', 'totalPaidAmount', 'acivity'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('airlines', AirlineController::class);
    Route::get('/airline', [AirlineController::class, 'index'])->name('airline.index');

    Route::resource('airport', AirportController::class);
    Route::get('/airport', [AirportController::class, 'index'])->name('airport.index');

    Route::resource('facility', FacilitiesController::class);
    Route::get('/facilities', [FacilitiesController::class, 'index'])->name('Facility.index');

    Route::resource('segment', SegmentController::class);
    Route::get('/segment', [SegmentController::class, 'index'])->name('segment.index');
    
    Route::get('/segment/{flight_id}/edit', [SegmentController::class, 'edit'])->name('segment.edit');
    Route::post('/segment/flightinfo', [SegmentController::class, 'storeFlightInfo'])->name('segment.flightsegment');
    Route::post('/segment/flightclass', [SegmentController::class, 'storeFlightSegment'])->name('segment.flightclass');

    Route::resource('promo', PromoController::class);
    Route::get('/promo', [PromoController::class, 'index'])->name('promo.index');

    Route::resource('transaction', TransactionContoller::class);
    Route::get('/transaction', [TransactionContoller::class, 'index'])->name('transaction.index');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
