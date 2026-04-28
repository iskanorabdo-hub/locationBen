<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Client;
use App\Models\Vehicule;
use App\Http\Requests\StoreReservationRequest;
use App\Services\ReservationService;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $reservationService) {}

    public function index()
    {
        $reservations = Reservation::with(['client', 'vehicule'])->latest()->paginate(10);
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $clients   = Client::orderBy('nom')->get();
        $vehicules = Vehicule::disponible()->get();
        return view('reservations.create', compact('clients', 'vehicules'));
    }

    public function store(StoreReservationRequest $request)
    {
        $data = $request->validated();

        // Vérifier la disponibilité
        if (!$this->reservationService->estDisponible($data['vehicule_id'], $data['date_debut'], $data['date_fin'])) {
            return back()->withErrors(['vehicule_id' => 'Ce véhicule n\'est pas disponible pour ces dates.'])->withInput();
        }

        $reservation = $this->reservationService->creer($data);

        return redirect()->route('reservations.show', $reservation)
                         ->with('success', 'Réservation créée avec succès.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['client', 'vehicule.categorie', 'paiement']);
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $clients   = Client::orderBy('nom')->get();
        $vehicules = Vehicule::all();
        return view('reservations.edit', compact('reservation', 'clients', 'vehicules'));
    }

    public function update(StoreReservationRequest $request, Reservation $reservation)
    {
        $reservation->update($request->validated());
        return redirect()->route('reservations.index')
                         ->with('success', 'Réservation mise à jour.');
    }

    public function destroy(Reservation $reservation)
    {
        $this->reservationService->annuler($reservation);
        return redirect()->route('reservations.index')
                         ->with('success', 'Réservation annulée.');
    }

    public function confirmer(Reservation $reservation)
    {
        $reservation->update(['statut' => 'confirmee']);
        return back()->with('success', 'Réservation confirmée.');
    }

    public function terminer(Reservation $reservation)
    {
        $reservation->update(['statut' => 'terminee']);
        $reservation->vehicule->update(['statut' => 'disponible']);
        return back()->with('success', 'Réservation terminée. Véhicule disponible.');
    }
}