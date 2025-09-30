<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\PromoCode;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\FlightSegment;
use App\Notifications\SendEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class FlightController extends Controller
{
    //
    public function index()
    {
        $airports = Airport::all();
        return view('frontend.index', compact('airports'));
    }
    public function airport()
    {
        $airport = Airport::all();
        return view('frontend.airport', compact('airport'));
    }
    public function searchFlights(Request $request)
    {
        $departure_airport_name = $request->input('departure_airport_name');
        $arrival_airport_name = $request->input('arrival_airport_name');
        $cabin_class = $request->input('cabin_class');
        $tanggal = $request->input('tanggal');

        $request->validate([
            'departure_airport_name' => 'required|string',
            'arrival_airport_name' => 'required|string'
        ]);
    
        // Cari ID berdasarkan nama bandara
        $departureAirport = Airport::where('city', $request->departure_airport_name)->value('id');
        $arrivalAirport = Airport::where('city', $request->arrival_airport_name)->value('id');
    
        // Jika tidak ditemukan, kembalikan dengan pesan error
        if (!$departureAirport || !$arrivalAirport) {
            return redirect()->back()->withErrors(['error' => 'Bandara tidak dapat ditemukan']);
        }
        
        // Promo
        $promoCode = $request->input('promo_code');
        $promo = null;

        if ($promoCode) {
            $promo = PromoCode::where('code', $promoCode)->first();
            session([
                "kodepromo" => $promo,
            ]);
            if (!$promo) {
                return redirect()->back()->with(['error' => 'Promo tidak valid!']);
            }
        }

        $classType = $request->cabin_class;
        session([
            "tanggal" => $request->tanggal,
        ]);
    
        $flights = Flight::whereHas('segments', function ($query) use ($departureAirport) {
                $query->where('sequence', 1)->where('airport_id', $departureAirport);
            })->whereHas('segments', function ($query) use ($arrivalAirport) {
                $query->where('sequence', function ($q) {
                    $q->selectRaw('MAX(sequence)')
                      ->from('flight_segments')
                      ->whereColumn('flight_id', 'flight_segments.flight_id');
                })->where('airport_id', $arrivalAirport);
            })->when($classType, function ($query) use ($classType) {
                $query->whereHas('classes', function ($q) use ($classType) {
                    $q->where('class_type', $classType);
                });
            })->with(['segments', 'airline', 'classes'])->get();
    
        return view('flights.search', [
            'flights' => $flights,
            'departure_airport_name' => $request->departure_airport_name,
            'arrival_airport_name' => $request->arrival_airport_name,
            'cabin_class' => $request->cabin_class,
            'tanggal' => $request->tanggal,
            'promo' => $promo,
        ]);
    }

    public function setDetail(Request $request) {
        // Validasi input
        $request->validate([
            'id' => 'required|exists:flights,id',
            'class_id' => 'required',
        ]);
    
        // Simpan data ke session
        session([
            'flight_id' => $request->id,
            'class_id' => $request->class_id,
            'finalPrice' => $request->finalPrice,
        ]);
    
        // Redirect ke halaman detail
        return redirect()->route('flights.detail');
    }
    
    public function showDetail() {
        // Ambil data dari session
        $flightId = session('flight_id');
        $classId = session('class_id');
        $finalPrice = session('finalPrice');
    
        // // Pastikan data tersedia
        if (!$flightId || !$classId) {
            return redirect()->route('frontend.index')->with('error', 'Data tidak tersedia.');
        }
    
        // Ambil data penerbangan
        $flights = Flight::with(['segments.airport', 'airline', 'classes'])->findOrFail($flightId);
    
        // Ambil hanya class yang dipilih
        $selectedClass = $flights->classes->where('id', $classId)->first();
        return view('flights.detail', compact('flights', 'finalPrice', 'selectedClass'));
    }

    public function showReview(Request $request) {
        $flights = Flight::findOrFail($request->id);
        $classId = $request->class_id;
        $selectedClass = $flights->classes->where('id', $classId)->first();

        // Simpan data input ke session
        session([
            'review_data' => [ // -> Ini nama session
                'telepon' => $request->input('telepon'),
                'email' => $request->input('email'),
                'sapaan' => $request->input('sapaan'),
                'namadepan' => $request->input('namadepan'),
                'namabelakang' => $request->input('namabelakang'),
            ]
        ]);

        $reviewData = session('review_data');
        $finalPrice = session('finalPrice');
        return view('flights.review', compact('flights', 'finalPrice', 'selectedClass', 'reviewData'));
    }
    
    // Payment
    public function showPayment(Request $request)
    {
        $reviewData = session('review_data');
        $promoCode = session('kodepromo');

        // Cek apakah transaksi sudah dibuat?
        if (session()->has('payment_data')) {
            // Sudah ada, pakai data lama
            $paymentData = session('payment_data');
        } else {
            $transaction = new Transaction();
            $transaction->name = $reviewData['namadepan'] . ' ' . $reviewData['namabelakang'];
            $transaction->email = $reviewData['email'];
            $transaction->phone = $reviewData['telepon'];
            $transaction->subtotal = session('finalPrice');
            $transaction->grandtotal = session('finalPrice');
            $transaction->flight_id = $request->flight_id;
            $transaction->flight_class_id = $request->class_id;
            $transaction->payment_status = 'pending';
            $transaction->save();

            session([
                'payment_data' => [
                    'price' => session('finalPrice'),
                    'from' => $request->from,
                    'to' => $request->to,
                    'fromcode' => $request->fromcode,
                    'tocode' => $request->tocode,
                    'fromtime' => $request->fromtime,
                    'totime' => $request->totime,
                    'flight_id' => $request->flight_id,
                    'class_id' => $request->class_id,
                    'transaction_id' => $transaction->id,
                ]
            ]);

            $paymentData = session('payment_data');
        }
        $tanggal = session('tanggal');
        return view('flights.payment', compact('paymentData', 'reviewData', 'tanggal', 'promoCode'));
    }

    public function markAsPaid(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        Notification::route('mail', $transaction->email)
            ->notify(new SendEmail($transaction));
        
        DB::table('flight_classes')
        ->where('id', $transaction->flight_class_id)
        ->decrement('total_seats', 1);

        $transaction->payment_status = 'paid';
        $transaction->save();

        // Hapus session booking
        session()->forget(['review_data', 'payment_data']);
        return response()->json(['success' => true]);
    }
}
