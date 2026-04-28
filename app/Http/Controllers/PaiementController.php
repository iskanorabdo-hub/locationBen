<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Reservation;
use App\Http\Requests\StorePaiementRequest;
use Carbon\Carbon;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with('reservation.client')->latest()->paginate(10);
        return view('paiements.index', compact('paiements'));
    }

    public function create(Reservation $reservation)
    {
        return view('paiements.create', compact('reservation'));
    }

    public function store(StorePaiementRequest $request)
    {
        $data = $request->validated();
        $data['statut']        = 'paye';
        $data['date_paiement'] = Carbon::now();
        $data['reference']     = 'PAY-' . strtoupper(uniqid());

        Paiement::create($data);

        // Confirmer la réservation après paiement
        Reservation::find($data['reservation_id'])->update(['statut' => 'confirmee']);

        return redirect()->route('reservations.index')
                         ->with('success', 'Paiement enregistré avec succès.');
    }

    public function show(Paiement $paiement)
    {
        $paiement->load('reservation.client', 'reservation.vehicule');
        return view('paiements.show', compact('paiement'));
    }
}