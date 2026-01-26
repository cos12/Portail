<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiMarche extends Model
{
    //
    protected $fillable = ['code_kpi', 'libelle_kpi', 'valeur', 'periode', 'ppm_id', 'marche_id', 'commentaire'];

    protected $dates = ['periode'];

    public function ppm()
    {
        return $this->belongsTo(Ppm::class);
    }

    public function marche()
    {
        return $this->belongsTo(Marche::class);
    }
}
