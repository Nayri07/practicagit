<?php

namespace App\Http\Controllers;

use App\Models\Ruta;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class RutaController extends Controller
{
    public function index()
    {
        $rutes = Ruta::where('usuari_id', auth()->id())->get();
        return view('rutes_index', compact('rutes'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('usuari_id', auth()->id())->get();
        return view('rutes_create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_time' => 'required|date',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'vehicle_id' => 'required|exists:vehicles,id',
            'seats' => 'required|integer|min:1',
            'price' => 'nullable|numeric',
            'description' => 'nullable|string'
        ]);

        Ruta::create([
            'usuari_id' => auth()->id(),
            'vehicle_id' => $request->vehicle_id,
            'date_time' => $request->date_time,
            'origin' => $request->origin,
            'destination' => $request->destination,
            'seats' => $request->seats,
            'seats_available' => $request->seats,
            'price' => $request->price,
            'description' => $request->description
        ]);

        return redirect()->route('home')->with('success', 'Ruta creada correctament.');
    }

    public function edit(Ruta $ruta)
    {
        abort_unless($ruta->usuari_id == auth()->id(), 403);
        $vehicles = Vehicle::where('usuari_id', auth()->id())->get();
        return view('rutes_edit', compact('ruta', 'vehicles'));
    }

    public function update(Request $request, Ruta $ruta)
    {
        abort_unless($ruta->usuari_id == auth()->id(), 403);

        $request->validate([
            'date_time' => 'required|date',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'vehicle_id' => 'required|exists:vehicles,id',
            'seats' => 'required|integer|min:1',
            'price' => 'nullable|numeric',
            'description' => 'nullable|string'
        ]);

        $ruta->update($request->all());

        return redirect()->route('home')->with('success', 'Ruta actualitzada correctament.');
    }

    public function destroy(Ruta $ruta)
    {
        abort_unless($ruta->usuari_id == auth()->id(), 403);

        $ruta->delete();

        return redirect()->route('home')->with('success', 'Ruta eliminada.');
    }

    public function publicIndex()
    {
        $rutes = Ruta::where('seats_available', '>', 0)->get();
        return view('rutes_public', compact('rutes'));
    }

    public function show(Ruta $ruta)
    {
        $ruta->load('vehicle', 'usuari');

        return view('rutes_show', compact('ruta'));
    }
    public function myRutes()
    {
        $rutes = Ruta::where('usuari_id', auth()->id())->get();
        return view('user_rutas', compact('rutes'));
    }
    
    public function search(Request $request)
    {
        $query = Ruta::query()->where('seats_available', '>', 0);

        if ($request->filled('origin')) {
            $query->where('origin', 'like', '%' . $request->origin . '%');
        }
        if ($request->filled('destination')) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }
        if ($request->filled('start_date')) {
            $query->whereDate('date_time', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date_time', '<=', $request->end_date);
        }
        if ($request->filled('min_seats')) {
            $query->where('seats_available', '>=', $request->min_seats);
        }

        $rutes = $query->get();

        return view('rutes_public', compact('rutes'));
    }

}
