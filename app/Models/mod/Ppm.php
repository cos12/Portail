<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Ppm extends Model
{
    use HasFactory;

    protected $table = 'traitements';

    protected $fillable = [
        'numero_ordre',
        'realisations_fr',
        'structure',
        'source_financement',
        'type_marche',
        'mode_passation',
        'montant_estime',
        'date_lancement',
        'date_attribution',
        'date_demarrage',
        'date_achevement',
        'date_approbation_ppm',
        'ppm_approuve',
        'extrait_approbation',
    ];

    protected $casts = [
        'montant_estime'       => 'decimal:2',
        'date_lancement'       => 'date',
        'date_attribution'     => 'date',
        'date_demarrage'       => 'date',
        'date_achevement'      => 'date',
        'date_approbation_ppm' => 'date',
    ];
}
