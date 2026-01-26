<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ppms', function (Blueprint $table) {
            $table->id();
            // Données générales
            $table->unsignedBigInteger('numero_ordre');              // input number
            $table->string('realisations_fr', 255);                  // text
            $table->string('structure', 50);                         // text
            $table->string('source_financement', 255);               // text
            $table->enum('type_marche', [                           // select
                'Fourniture',
                'Service',
                'Travaux',
                'Concession',
                'Prestation_Intellectuel',
            ]);
            $table->enum('mode_passation', [                         // select
                'appel_offres_pre_qualif',
                'consultation_concurrentielle',
                'ao_ouvert_international',
                'ao_ouvert_national',
                'ao_restreint_international',
                'ao_restreint_national',
                'consultation_fournisseurs',
                'entente_directe',
                'consultation_directe',
                'ao_deux_etapes',
                'consultation_simplifiee',
            ]);
            $table->decimal('montant_estime', 15, 2)->nullable();    // number step="0.01"
            $table->date('date_lancement')->nullable();
            $table->date('date_attribution')->nullable();
            $table->date('date_demarrage')->nullable();
            $table->date('date_achevement')->nullable();
            // Approbation PPM
            $table->date('date_approbation_ppm')->nullable();
            // On stocke les chemins des fichiers (pas le fichier lui‑même)
            $table->string('ppm_approuve')->nullable();
            $table->string('extrait_approbation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppms');
    }
};
