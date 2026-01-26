<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ppa;

class PpaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ppas = Ppa::paginate(4);
        return view('ppas.index', compact('ppas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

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
        //
           
        $this->validate($request, [
            'Intitule' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'montant_estimatif' => 'required|numeric',
            'procedure' => 'required|string|max:255',
            'financement' => 'required|string|max:255',
            'service_responsable' => 'required|string|max:255',
            'lancement_prevu' => 'required|date',
            'observations' => 'nullable|string'
        ]);

        $ppa = new Ppa;
        $ppa->Intitule = $request->input('Intitule');
        $ppa->type = $request->input('type');
        $ppa->montant_estimatif = $request->input('montant_estimatif');
        $ppa->procedure = $request->input('procedure');
        $ppa->financement = $request->input('financement');
        $ppa->service_responsable = $request->input('service_responsable');
        $ppa->lancement_prevu = $request->input('lancement_prevu');
        $ppa->observations = $request->input('observations');
        $ppa->save();
        return redirect('/ppas')->with('success', 'PPA créé avec succès.');   
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $ppa = Ppa::findOrFail($id);
        $ppa->delete();
        return redirect('/ppas')->with('success', 'PPA supprimé avec succès');
    }
}
