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
        //
        $ppms = Ppm::paginate(4);
        return view('ppm.index', compact('ppms'));
    }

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
            // Validation des données
            $this->validate($request, [
                'numero_ordre'       => 'required|integer|max:999999',
                'realisations_fr'    => 'required|string|max:255',
            ]);

            $ppm = new Ppm;
            $ppm->numero_ordre = $request->input('numero_ordre');
            $ppm->realisations_fr= $request->input ('realisations_fr');
            $ppm->save();
            return redirect('/ppm')->with('success' , 'PPM enregistréer avec succès');
            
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
        $ppm = Ppm::findOrFail($id);
        $ppm->delete();
        return redirect('/ppm')->with('success', 'PPM supprimé avec succès');
    }

}

