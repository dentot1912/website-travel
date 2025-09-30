<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airline;
use App\Models\Airport;
use Illuminate\Http\Request;
use App\Models\FlightSegment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AirportController extends Controller
{
    public function index()
    {
        $airport = Airport::all();
        return view('airport.index', compact('airport'));
    }

    public function create()
    {
        $airport = Airport::all();
        return view('airport.create', compact('airport'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'iata_code' => 'required|string|max:10|unique:airports,iata_code',
            'name' => 'required|string|max:255',
            'image' => 'nullable',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        Airport::create($request->all());

        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Menambahkan bandara ' . $request->name,
                'type' => 'add',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        if ($request->has('create_another')) {
            return redirect()->route('airport.create')->with('success', 'Airport added!');
        }

        return redirect()->route('airport.index')->with('success', 'Airport added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit(Airport $airport)
    {
        return view('airport.edit', compact('airport'));
    }

    public function update(Request $request, Airport $airport)
    {
        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Mengedit bandara ' . $airport->name,
                'type' => 'edit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $request->validate([
            'iata_code' => 'required|string|max:10|unique:airport,iata_code,' . $airport->id,
            'name' => 'required|string|max:255',
            'image' => 'nullable',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        $airport->update($request->all());
        return redirect()->route('airport.index')->with('success', 'Airport updated!');
    }

    public function destroy(Airport $airport)
    {
        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Menghapus bandara ' . $airport->name,
                'type' => 'delete',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $airport->delete();
        return redirect()->route('airport.index')->with('success', 'Airport deleted!');
    }
}
