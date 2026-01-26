<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PpmActivite extends Controller
{
    //
    public function index()
    {
        return view('cpmp.ppms.activites.index');
    }
}
