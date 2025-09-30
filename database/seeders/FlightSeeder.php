<?php

namespace Database\Seeders;

use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FlightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('airports')->insert([
            ['iata_code' => 'JFK', 'name' => 'John F. Kennedy International Airport', 'image' => 'http://127.0.0.1:8000/frontend/assets/logo.svg', 'city' => 'New York', 'country' => 'USA'],
            ['iata_code' => 'LAX', 'name' => 'Los Angeles International Airport', 'image' => 'http://127.0.0.1:8000/frontend/assets/logo.svg', 'city' => 'Los Angeles', 'country' => 'USA'],
        ]);

        DB::table('flights')->insert([
            ['flight_number' => 'AA100', 'airline_id' => 1],
            ['flight_number' => 'DL200', 'airline_id' => 1],
        ]);

        DB::table('flight_segments')->insert([
            ['sequence' => 1, 'flight_id' => 1, 'airport_id' => 1, 'time' => Carbon::now()],
            ['sequence' => 2, 'flight_id' => 1, 'airport_id' => 2, 'time' => Carbon::now()->addHours(5)],
        ]); 
    }
}
