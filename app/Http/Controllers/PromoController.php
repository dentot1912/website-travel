<?php

namespace App\Http\Controllers;

use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PromoController extends Controller
{
    //
    public function index()
    {
        $promo = PromoCode::all();
        return view('promo.index', compact('promo'));
    }
    public function create()
    {
        $promo = PromoCode::all();
        return view('promo.create', compact('promo'));
    }
    public function edit(PromoCode $promo)
    {
        return view('promo.edit', compact('promo'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255',
            'discount' => 'required|integer',
            'discount_type' => 'required|string|max:255',
        ]);

        PromoCode::create($request->all());

        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Menambahkan kode promo ' . $request->code,
                'type' => 'add',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        return redirect()->route('promo.index')->with('success', 'Promo added!');
    }
    public function update(Request $request, PromoCode $promo)
    {
        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Mengedit kode promo ' . $promo->code,
                'type' => 'edit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $request->validate([
            'code' => 'required|string|max:255',
            'discount' => 'required|integer',
            'discount_type' => 'required|string|max:255',
        ]);

        $promo->update($request->all());
        return redirect()->route('promo.index')->with('success', 'Promo updated!');
    }
    public function destroy(PromoCode $promo)
    {
        DB::table('activities')->insertOrIgnore([
            [
                'admin' => Auth::user()->name,
                'activity' => 'Menghapus kode promo ' . $promo->code,
                'type' => 'delete',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        $promo->delete();
        return redirect()->route('promo.index')->with('success', 'Promo deleted!');
    }
}
