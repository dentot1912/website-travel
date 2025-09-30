<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airline;
use App\Models\Airport;
use Illuminate\Http\Request;
use App\Models\FlightSegment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AirlineController extends Controller
{
    public function index()
    {
        $airline = Airline::all();
        return view('airline.index', compact('airline'));
    }

    public function create()
    {
        $airline = Airline::all();
        return view('airline.create', compact('airline'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10|unique:airlines,code',
            'name' => 'required|string|max:255',
            'logo' => 'required|string', // Jika file upload, gunakan 'image'
        ]);

        Airline::create($request->all());

        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Menambahkan airline ' . $request->name,
                'type' => 'edit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        
        if ($request->has('create_another')) {
            return redirect()->route('airlines.create')->with('success', 'Airline added!');
        }

        return redirect()->route('airline.index')->with('success', 'Airline added!');
    }

    public function show(Airline $airline)
    {
        return view('airline.show', compact('airline'));
    }

    public function edit(Airline $airline)
    {
        return view('airline.edit', compact('airline'));
    }

    public function update(Request $request, Airline $airline)
    {
        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Mengedit airline ' . $airline->name,
                'type' => 'edit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $request->validate([
            'code' => 'required|string|max:10|unique:airlines,code,' . $airline->id,
            'name' => 'required|string|max:255',
            'logo' => 'required|string',
        ]);

        $airline->update($request->all());
        return redirect()->route('airline.index')->with('success', 'Airline updated!');
    }

    public function destroy(Airline $airline)
    {
        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Menghapus airline ' . $airline->name,
                'type' => 'delete',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $airline->delete();
        return redirect()->route('airline.index')->with('success', 'Airline deleted!');
    }
}