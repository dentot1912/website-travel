<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\FlightClass;
use Illuminate\Http\Request;
use App\Models\FlightSegment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SegmentController extends Controller
{
    //
    public function index()
    {
        $flightSegments = FlightSegment::with(['flight', 'airport'])->paginate(16);
        return view('segment.index', compact('flightSegments'));
    }

    public function create()
    {
        $airline = Airline::all();
        return view('segment.create', compact('airline'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit(string $flight_id)
    {
        // Ambil semua segment untuk flight_id ini, urut berdasarkan sequence
        $segments = FlightSegment::with(['flight', 'airport'])
                    ->where('flight_id', $flight_id)
                    ->orderBy('sequence')
                    ->get();

        // Kalau data kosong, bisa abort
        if ($segments->isEmpty()) {
            abort(404, 'Segments not found.');
        }

        // Ambil airlines kalau mau dipakai di form edit
        $airport = Airport::all();

        // Kirim ke view edit
        return view('segment.edit', compact('segments', 'airport'));
    }

    public function update(Request $request, string $flight_id)
    {
        $segmentIds = $request->input('segment_ids');

        foreach ($segmentIds as $id) {
            $segment = FlightSegment::findOrFail($id);
            
            // Update sesuai input form
            $segment->airport_id = $request->input('airport_id')[$id];
            $segment->time = $request->input('duration')[$id];
            $segment->save();
        }

        return redirect()->route('segment.index')->with('success', 'Segments updated.');
    }

    public function storeFlightInfo(Request $request)
    {
        $validated = $request->validate([
            'flight_number' => 'required|string',
            'airline_id' => 'required|exists:airlines,id',
        ]);

        $flight = Flight::create([
            'flight_number' => $validated['flight_number'],
            'airline_id' => $validated['airline_id'],
        ]);

        $airport = Airport::all();

        // Redirect ke step 2 (flight segment), bawa ID flight-nya
        return view('segment.flightsegment', compact('airport', 'flight'));
    }

    public function destroy(FlightSegment $segment)
    {
        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Menghapus penerbangan dari ' . $segment->first()->airport->city,
                'type' => 'delete',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $segment->delete();
        return redirect()->route('segment.index')->with('success', 'Flight deleted!');
    }

    public function storeFlightSegment(Request $request)
    {
        $validated = $request->validate([
            'flight_id' => 'required|exists:flights,id',

            'sequence' => 'required|integer',
            'airport_id' => 'required|exists:airports,id',
            'duration' => 'required|date',

            'sequence2' => 'required|integer',
            'airport_id2' => 'required|exists:airports,id',
            'duration2' => 'required|date',
        ]);

        // Insert segment pertama
        FlightSegment::create([
            'flight_id' => $validated['flight_id'],
            'sequence' => $validated['sequence'],
            'airport_id' => $validated['airport_id'],
            'time' => $validated['duration'],
        ]);

        // Insert segment kedua
        FlightSegment::create([
            'flight_id' => $validated['flight_id'],
            'sequence' => $validated['sequence2'],
            'airport_id' => $validated['airport_id2'],
            'time' => $validated['duration2'],
        ]);

        $flightid = $request->input('flight_id');

        // Redirect ke step berikutnya (Flight Class)
        return view('segment.flightclass', compact('flightid'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'flight_id' => 'required|exists:flights,id',

            'price-economy' => 'required|integer',
            'seat-economy' => 'required|integer',

            'price-business' => 'required|integer',
            'seat-business' => 'required|integer',

            'price-first' => 'required|integer',
            'seat-first' => 'required|integer',
        ]);

        // Insert class pertama
        FlightClass::create([
            'flight_id' => $validated['flight_id'],
            'class_type' => 'Economy',
            'price' => $validated['price-economy'],
            'total_seats' => $validated['seat-economy'],
        ]);

        // Insert class kedua
        FlightClass::create([
            'flight_id' => $validated['flight_id'],
            'class_type' => 'Business',
            'price' => $validated['price-business'],
            'total_seats' => $validated['seat-business'],
        ]);

        // Insert class ketiga
        FlightClass::create([
            'flight_id' => $validated['flight_id'],
            'class_type' => 'First',
            'price' => $validated['price-first'],
            'total_seats' => $validated['seat-first'],
        ]);

        // Kembali ke table
        return redirect()->route('segment.index')
        ->with('success', 'Flight classes added.');
    }
}
