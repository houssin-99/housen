<?php

namespace App\Http\Controllers;

use App\Models\SnackBox;
use App\Models\Frituur;
use Illuminate\Http\Request;

class SnackBoxController extends Controller
{
    // 1. KLANTENPAGINA: Toon alleen beschikbare boxen
    public function index()
    {
        $boxes = SnackBox::with('frituur')->where('is_reserved', false)->get();
        return view('welcome', compact('boxes')); // Stuurt naar welcome.blade.php
    }

    // 2. ADMINPAGINA: Toon het formulier en ALL boxen (bestellingen)
    public function admin()
    {
        $boxes = SnackBox::with('frituur')->get(); // Haalt ALLES op
        $frituren = Frituur::all(); 
        return view('admin', compact('boxes', 'frituren')); // Stuurt naar admin.blade.php
    }

    // 3. CREATE (Admin actie)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'frituur_id' => 'required'
        ]);

        SnackBox::create($request->all());
        return redirect()->back();
    }

    // 4. UPDATE (Klanten actie)
    public function reserve($id)
    {
        $box = SnackBox::findOrFail($id);
        $box->is_reserved = true;
        $box->save();
        return redirect()->back();
    }

    // 5. DELETE (Admin actie)
    public function destroy($id)
    {
        SnackBox::destroy($id);
        return redirect()->back();
    }
}