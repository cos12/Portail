<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Ppa;
use App\Models\Ppm;
use App\Models\Marche;

use Illuminate\Http\Request;

class CpmpController extends Controller
{
    //

    public function dashboard()
    {
        // Vérification des modèles avec fallback
        $total_ppa = class_exists('App\Models\Ppa') ? Ppa::count() : 0;
        $total_ppm = class_exists('App\Models\Ppm') ? Ppm::count() : 0;
        $marches_encours = class_exists('App\Models\Marche') ? Marche::where('statut', 'en_cours')->count() : 0;
        $marches_executes = class_exists('App\Models\Marche') ? Marche::where('statut', 'execute')->count() : 0;
        $marches_retard = class_exists('App\Models\Marche') ? Marche::where('statut', 'en_retard')->count() : 0;

        $stats = compact(
            'total_ppa', 'total_ppm', 
            'marches_encours', 'marches_executes', 'marches_retard'
        );

        return view('cpmp.dashboard', $stats);
    }
}
