<?php

namespace App\Http\Controllers;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\FlightSegment;
use App\Models\Flight;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilitiesController extends Controller
{
    //
    public function index()
    {
        $facilities = Facility::all();
        return view('facility.index', compact('facilities'));
    }
    public function create()
    {
        $facilities = Facility::all();
        return view('facility.create', compact('facilities'));
    }
}
