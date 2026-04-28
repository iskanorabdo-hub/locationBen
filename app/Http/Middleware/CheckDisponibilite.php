<?php

namespace App\Http\Middleware;

use Closure;
use App\Services\DisponibiliteService;

class CheckDisponibilite
{
    protected $disponibiliteService;
    
    public function __construct(DisponibiliteService $disponibiliteService)
    {
        $this->disponibiliteService = $disponibiliteService;
    }
    
    public function handle($request, Closure $next)
    {
        // Vérification automatique de disponibilité avant réservation
        if ($request->isMethod('post') && $request->route()->getName() === 'reservations.store') {
            $data = $request->all();
            
            if (!$this->disponibiliteService->estDisponible(
                $data['vehicule_id'],
                $data['date_debut'],
                $data['date_fin']
            )) {
                return back()->withErrors(['vehicule_id' => 'Ce véhicule n\'est plus disponible pour ces dates.']);
            }
        }
        
        return $next($request);
    }
}