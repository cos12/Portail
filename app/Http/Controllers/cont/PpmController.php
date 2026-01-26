<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ppm;
use Illuminate\Support\Facades\Storage;

class PpmController extends Controller
{
    //
    public function index()
    {
        return view('ppm.index');
    }
     /**
     * Store a newly created resource in storage.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * 
     */
  public function store(Request $request)
    {
        // Validation des données
        $this->validate($request, [
            'step'               => 'required|in:1',
            'numero_ordre'       => 'required|integer|max:999999',
            'realisations_fr'    => 'required|string|max:255',
            'structure'          => 'required|string|max:50',
            'source_financement' => 'required|string|max:255',
            'type_marche' => 'required|in:Fourniture,Service,Travaux,Concession,Prestation_Intellectuel',
            'mode_passation' => 'required|in:
                appel_offres_pre_qualif,
                consultation_concurrentielle,
                ao_ouvert_international,
                ao_ouvert_national,
                ao_restreint_international,
                ao_restreint_national,
                consultation_fournisseurs,
                entente_directe,
                consultation_directe,
                ao_deux_etapes,
                consultation_simplifiee',
            'montant_estime'        => 'nullable|numeric|min:0',
            'date_lancement'        => 'nullable|date',
            'date_attribution'      => 'nullable|date',
            'date_demarrage'        => 'nullable|date',
            'date_achevement'       => 'nullable|date',
            'date_approbation_ppm'  => 'nullable|date',
            'ppm_approuve'       => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'extrait_approbation'=> 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'action'             => 'required|in:next,save_draft,submit',
        ]);

        $ppm = new Ppm;
        $ppm->numero_ordre = $request->input('numero_ordre');
        $ppm->realisations_fr= $request->input ('realisations_fr');
        $ppm->structure= $request->input ('structure');
        $ppm->source_financement= $request->input ('source_financement');
        $ppm->type_marche= $request->input ('type_marche');
        $ppm->mode_passation= $request->input ('mode_passation');
        $ppm->montant_estime= $request->input ('montant_estime') ?? null;
        $ppm->date_lancement= $request->input ('date_lancement') ?? null;
        $ppm->date_attribution= $request->input ('date_attribution') ?? null;
        $ppm->date_demarrage= $request->input ('date_demarrage') ?? null;
        $ppm->date_achevement= $request->input ('date_achevement') ?? null;
        $ppm->date_approbation_ppm= $request->input ('date_approbation_ppm') ?? null;
        $ppm->save();
        return response('/ppm')->with('success' , 'PPM enregistréer');
        
    }

}

