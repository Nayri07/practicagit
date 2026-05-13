<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;
use App\Models\Ruta;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ReservaActualitzada;

class ReservationController extends Controller
{
    public function store(Request $request, Ruta $ruta)
    {
        $request->validate([
            'places_reservades' => 'required|integer|min:1|max:' . $ruta->seats_available
        ]);

        $reserva = Reserva::create([
            'usuari_id' => auth()->id(),
            'ruta_id' => $ruta->id,
            'places_reservades' => $request->places_reservades,
            'estat' => 'pendent'
        ]);

        $ruta->decrement('seats_available', $request->places_reservades);

        $ruta->usuari->notify(new ReservaActualitzada($reserva, 'creada'));
        auth()->user()->notify(new ReservaActualitzada($reserva, 'creada'));

        return back()->with('success', 'Reserva creada correctament.');
    }

    public function index()
    {
        $reserves = Reserva::with('ruta.vehicle', 'ruta.usuari')
                    ->where('usuari_id', auth()->id())
                    ->get();

        return view('reserves_index', compact('reserves'));
    }

    public function cancel(Reserva $reserva)
    {
        if ($reserva->usuari_id != auth()->id()) abort(403);

        if (!in_array($reserva->estat, ['pendent', 'confirmada'])) {
            return back()->with('error', 'No es pot cancel·lar aquesta reserva.');
        }

        $reserva->estat = 'cancel-lada';
        $reserva->save();

        $ruta = $reserva->ruta;
        $ruta->seats_available += $reserva->places_reservades;
        $ruta->save();

        $reserva->usuari->notify(new ReservaActualitzada($reserva, 'cancel-lada'));
        $ruta->usuari->notify(new ReservaActualitzada($reserva, 'cancel-lada'));

        return back()->with('success', 'Reserva cancel-lada correctament.');
    }

    public function manage(Ruta $ruta)
    {
        abort_unless($ruta->usuari_id == auth()->id(), 403);

        $reserves = $ruta->reserves()->with('usuari')->get();

        return view('reserves_manage', compact('ruta', 'reserves'));
    }

    public function accept(Reserva $reserva)
    {
        $ruta = $reserva->ruta;
        abort_unless($ruta->usuari_id == auth()->id(), 403);

        if ($reserva->estat != 'pendent') return back()->with('error', 'Reserva no pendent.');

        $reserva->estat = 'confirmada';
        $reserva->save();

        $reserva->usuari->notify(new ReservaActualitzada($reserva, 'confirmada'));

        return back()->with('success', 'Reserva acceptada.');
    }

    public function reject(Reserva $reserva)
    {
        $ruta = $reserva->ruta;
        abort_unless($ruta->usuari_id == auth()->id(), 403);

        if ($reserva->estat != 'pendent') return back()->with('error', 'Reserva no pendent.');

        $reserva->estat = 'cancel-lada';
        $reserva->save();

        $reserva->usuari->notify(new ReservaActualitzada($reserva, 'cancel-lada'));

        $ruta->seats_available += $reserva->places_reservades;
        $ruta->save();

        return back()->with('success', 'Reserva rebutjada.');
    }
}
