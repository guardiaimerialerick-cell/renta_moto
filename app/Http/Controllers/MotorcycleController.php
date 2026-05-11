<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use Illuminate\Http\Request;

class MotorcycleController extends Controller
{
    public function index()
    {
        $motos = Motorcycle::all();
        return view('inventory.index', compact('motos'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'engine_cc' => 'required|string|max:20',
            'license_plate' => 'required|string|unique:motorcycles,license_plate|max:20',
            'price_per_day' => 'required|numeric|min:0',
        ]);

        Motorcycle::create($data);

        return redirect()->route('inventory.index')->with('success', 'Moto registrada en el inventario.');
    }

    public function edit(Motorcycle $motorcycle)
    {
        return view('inventory.edit', compact('motorcycle'));
    }

    public function update(Request $request, Motorcycle $motorcycle)
    {
        $data = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'engine_cc' => 'required|string|max:20',
            'license_plate' => 'required|string|max:20|unique:motorcycles,license_plate,' . $motorcycle->id,
            'price_per_day' => 'required|numeric|min:0',
        ]);

        $motorcycle->update($data);

        return redirect()->route('inventory.index')->with('success', 'Moto actualizada correctamente.');
    }

    public function destroy(Motorcycle $motorcycle)
    {
        $motorcycle->delete();
        return redirect()->route('inventory.index')->with('success', 'Moto eliminada correctamente.');
    }
}
