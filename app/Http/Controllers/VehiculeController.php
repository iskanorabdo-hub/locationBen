<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Vehicule;
use App\Models\Categorie;
use App\Models\Agence;
use App\Http\Requests\StoreVehiculeRequest;

class VehiculeController extends Controller
{
    public function index()
    {
        $vehicules = Vehicule::with(['categorie', 'agence'])->latest()->paginate(10);
        return view('vehicules.index', compact('vehicules'));
    }

    public function create()
    {
        $categories = Categorie::all();
        $agences    = Agence::all();
        return view('vehicules.create', compact('categories', 'agences'));
    }

    public function store(StoreVehiculeRequest $request)
    {
        $data = $request->validated();

        // Upload image si présente
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('vehicules', 'public');
        }

        Vehicule::create($data);

        return redirect()->route('vehicules.index')
                         ->with('success', 'Véhicule ajouté avec succès.');
    }

    public function show(Vehicule $vehicule)
    {
        $vehicule->load(['categorie', 'agence', 'reservations.client']);
        return view('vehicules.show', compact('vehicule'));
    }

    public function edit(Vehicule $vehicule)
    {
        $categories = Categorie::all();
        $agences    = Agence::all();
        return view('vehicules.edit', compact('vehicule', 'categories', 'agences'));
    }

    public function update(StoreVehiculeRequest $request, Vehicule $vehicule)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('vehicules', 'public');
        }

        $vehicule->update($data);

        return redirect()->route('vehicules.index')
                         ->with('success', 'Véhicule mis à jour.');
    }

    public function destroy(Vehicule $vehicule)
    {
        $vehicule->delete();
        return redirect()->route('vehicules.index')
                         ->with('success', 'Véhicule supprimé.');
    }
    /**
 * Vérifier l'unicité de l'immatriculation en temps réel (AJAX)
 */
public function checkImmatriculation(Request $request)
{
    $request->validate([
        'immatriculation' => 'required|string',
        'id' => 'nullable|exists:vehicules,id'
    ]);
    
    $exists = Vehicule::where('immatriculation', $request->immatriculation)
        ->when($request->id, function($query) use ($request) {
            return $query->where('id', '!=', $request->id);
        })
        ->exists();
    
    return response()->json([
        'exists' => $exists,
        'message' => $exists ? 'Cette immatriculation est déjà utilisée' : 'Immatriculation disponible'
    ]);
}
}