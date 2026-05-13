<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::where('usuari_id', auth()->id())->get();
        return view('index', compact('vehicles'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'matricula' => 'required|string|max:50|unique:vehicles',
            'places' => 'required|integer|min:1|max:8',
            'model' => 'nullable|string|max:255',
            'any' => 'nullable|integer',
        ]);

        Vehicle::create([
            'usuari_id' => auth()->id(),
            'nom' => $request->nom,
            'matricula' => $request->matricula,
            'places' => $request->places,
            'model' => $request->model,
            'any' => $request->any,
        ]);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle creat correctament.');
    }

    public function edit(Vehicle $vehicle)
    {
        $this->authorizeOwner($vehicle);
        return view('edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $this->authorizeOwner($vehicle);

        $request->validate([
            'nom' => 'required|string|max:255',
            'matricula' => 'required|string|max:50|unique:vehicles,matricula,' . $vehicle->id,
            'places' => 'required|integer|min:1|max:8',
            'model' => 'nullable|string|max:255',
            'any' => 'nullable|integer',
        ]);

        $vehicle->update($request->all());

        return redirect()->route('vehicles.index')->with('success', 'Vehicle actualitzat correctament.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $this->authorizeOwner($vehicle);

        if ($vehicle->rutes()->count() > 0) {
            return back()->with('error', 'No es pot eliminar aquest vehicle perquè té rutes actives.');
        }

        $vehicle->delete();
        return back()->with('success', 'Vehicle eliminat correctament.');
    }

    private function authorizeOwner(Vehicle $vehicle)
    {
        abort_unless($vehicle->usuari_id == auth()->id(), 403);
    }
}
