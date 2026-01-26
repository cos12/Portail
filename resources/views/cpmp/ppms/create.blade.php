<x-app-layout>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-white">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
  
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Tableau de suivi en temps réel des marchés publics</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">   
                <!-- Button to trigger modal -->
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#buySellModal">
                    Créer un nouveau PPM
                </button>
                
                <br><br>
        
                <!-- Info Boxes -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-file-contract"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Marchés en cours</span>
                                <span class="info-box-number">150</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Exécutés</span>
                                <span class="info-box-number">53<sup style="font-size: 14px">%</sup></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-clock"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">En attente</span>
                                <span class="info-box-number">44</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-exclamation-triangle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">En retard</span>
                                <span class="info-box-number">65</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                 @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                
                
                    @csrf
                    <div class="modal fade" id="buySellModal" tabindex="-5" aria-labelledby="buySellModal" aria-hidden="true">
                        <select class="form-select" id="ppm_id" name="product_id">
                        
                        </select>    
                    <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="buySellModal">Créer un PPM</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Form -->
                                    <form id="buySellModal"  action="{{ route('ppm.store') }}" method="POST" enctype="multipart/form-data">     
                                        <div class="tab-content" style="overflow-x: auto; white-space: nowrap;">
                                            <div class="tab-pane fade show active" id="step1">
                                                <input type="hidden" name="step" value="1">
                                                
                                                <h5>Données générales</h5>
                                                
                                                <div class="form-grid" style="overflow-x: auto;">
                                                    <div class="form-group">
                                                        <label for="numero_ordre">Ordre :</label>
                                                        <input type="number" id="numero_ordre" name="numero_ordre" required max="999999">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="realisations_fr">Réalisations envisagées en français :</label>
                                                        <input type="text" id="realisations_fr" name="realisations_fr" required maxlength="255">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="structure">Structure :</label>
                                                        <input type="text" id="structure" name="structure" required maxlength="50">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="source_financement">Source de Financement :</label>
                                                        <input type="text" id="source_financement" name="source_financement" required maxlength="255">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="type_marche">Type de Marché</label>
                                                        <select id="type_marche" name="type_marche" required>
                                                            <option value="">-- Sélectionnez --</option>
                                                            <option value="Fourniture">Fourniture</option>
                                                            <option value="Service">Service</option>
                                                            <option value="Travaux">Travaux</option>
                                                            <option value="Concession">Concession</option>
                                                            <option value="Prestation_Intellectuel">Prestation Intellectuel</option>
                                                        </select>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="mode_passation">Mode de Passation</label>
                                                        <select id="mode_passation" name="mode_passation" required>
                                                            <option value="">-- Sélectionnez --</option>
                                                            <option value="appel_offres_pre_qualif">Appel d'offres précédé d'une pré qualification</option>
                                                            <option value="consultation_concurrentielle">Consultation concurrentielle des candidats</option>
                                                            <option value="ao_ouvert_international">Appel d'Offres Ouvert International</option>
                                                            <option value="ao_ouvert_national">Appel d'Offres Ouvert National</option>
                                                            <option value="ao_restreint_international">Appel d'Offres Restreint International</option>
                                                            <option value="ao_restreint_national">Appel d'Offres Restreint National</option>
                                                            <option value="consultation_fournisseurs">Consultation des fournisseurs</option>
                                                            <option value="entente_directe">Entente directe</option>
                                                            <option value="consultation_directe">Consultation directe des candidats</option>
                                                            <option value="ao_deux_etapes">Appel d'offres en deux étapes</option>
                                                            <option value="consultation_simplifiee">Consultation Simplifiée</option>
                                                        </select>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="montant_estime">Montant estimé :</label>
                                                        <input type="number" id="montant_estime" name="montant_estime" step="0" min="1">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="date_lancement">Date prévue de lancement de sélection</label>
                                                        <input type="date" id="date_lancement" name="date_lancement">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="date_attribution">Date prévue d'attribution du contrat</label>
                                                        <input type="date" id="date_attribution" name="date_attribution">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="date_demarrage">Date prévue de démarrage des prestations</label>
                                                        <input type="date" id="date_demarrage" name="date_demarrage">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="date_achevement">Date prévue d'achèvement des prestations</label>
                                                        <input type="date" id="date_achevement" name="date_achevement">
                                                    </div> <br>
                                                    
                                                    <div class="form-actions">
                                                        <button type="submit" name="action" value="next" class="btn btn-primary">Suivant →</button>
                                                        <button type="reset" class="btn btn-outline-warning">Réinitialiser</button>
                                                    </div>
                                                </div>

                                                <h5>Approbation du PPM par la CNCMP</h5>
                                                
                                                <div class="form-grid" style="overflow-x: auto;">
                                                    <div class="form-group">
                                                        <label for="date_approbation_ppm">Date d'approbation du PPM par la CNCMP</label>
                                                        <input type="date" id="date_approbation_ppm" name="date_approbation_ppm">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="ppm_approuve">PPM approuvé par la CNCMP</label>
                                                        <input type="file" id="ppm_approuve" name="ppm_approuve" accept=".pdf,.doc,.docx">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="extrait_approbation">Extrait d'approbation PPM</label>
                                                        <input type="file" id="extrait_approbation" name="extrait_approbation" accept=".pdf,.doc,.docx">
                                                    </div> <br >
                                                    
                                                    <div class="form-actions">
                                                        <button type="submit" name="action" value="save_draft" class="btn btn-outline-warning">Sauvegarder brouillon</button>
                                                        <button type="submit" name="action" value="submit" class="btn btn-success">Valider</button>
                                                        <button type="button" class="btn btn-outline-danger" onclick="window.close () || history.back()">Annuler</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>        
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </section>  
    </div>

    <script>
       $('#buySellModal').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                url: '{{ URL('ppm.create') }}',
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('#').modal('hide');
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        });
    </script>    

    <script >
        // Script pour gérer les onglets
        document.addEventListener('DOMContentLoaded', function () {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content > div');

            tabButtons.forEach((button, index) => {
                button.addEventListener('click', () => {
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.style.display = 'none');

                    button.classList.add('active');
                    tabContents[index].style.display = 'block';
                });
            });

            // Activer le premier onglet par défaut
            if (tabButtons.length > 0) {
                tabButtons[0].click();
            }
        });
    </script>

    <script >
        // Script pour gérer les étapes du formulaire
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('ppmForm');
            const steps = form.querySelectorAll('.form-step');
            let currentStep = 0;

            function showStep(step) {
                steps.forEach((s, index) => {
                    s.style.display = index === step ? 'block' : 'none';
                });
            }

            form.addEventListener('click', function (e) {
                if (e.target.matches('.next-step')) {
                    e.preventDefault();
                    if (currentStep < steps.length - 1) {
                        currentStep++;
                        showStep(currentStep);
                    }
                } else if (e.target.matches('.prev-step')) {
                    e.preventDefault();
                    if (currentStep > 0) {
                        currentStep--;
                        showStep(currentStep);
                    }
                }
            });

            // Afficher la première étape au chargement
            showStep(currentStep);
        });
    </script>

    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:#f3f4f6;
            margin:0;
            padding:0;
        }

        .page-wrapper {
            padding: 2rem 1rem;
        }

        .card {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
            padding: 1.5rem 2rem;
        }

        .btn {
            display: inline-block;
            padding: 0.45rem 0.9rem;
            border-radius: 4px;
            border: 1px solid transparent;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-warning {
            background: #facc15;
            border-color: #eab308;
            color: #1f2933;
        }

        .btn-success {
            background: #16a34a;
            border-color: #15803d;
            color: #ffffff;
        }

        .btn:hover {
            opacity: 0.9;
        }

        h2 {
            margin: 0.5rem 0 1rem;
            font-size: 1.4rem;
        }

        h5 {
            margin: 1.5rem 0 0.75rem;
            font-size: 1.05rem;
        }

        /* Tabs simples */
        .tabs {
            display: flex;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 1rem;
            gap: 0.25rem;
        }

        .tab-button {
            padding: 0.5rem 0.9rem;
            border: 1px solid #e5e7eb;
            border-bottom: none;
            border-radius: 6px 6px 0 0;
            background: #f9fafb;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .tab-button.active {
            background: #ffffff;
            font-weight: 600;
        }

        .tab-content {
            padding-top: 0.5rem;
        }

        .alert {
            padding: 0.6rem 0.9rem;
            border-radius: 4px;
            margin-bottom: 0.75rem;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #ecfdf3;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        /* Grille de formulaire */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem 1.25rem;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        label {
            font-size: 0.85rem;
            color: #374151;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 0.35rem 0.5rem;
            font-size: 0.9rem;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.25);
        }

        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            margin-top: 0.25rem;
        }

        .radio-inline {
            display: inline-flex;
            align-items: center;
            margin-right: 0.5rem;
            gap: 0.25rem;
        }

        .form-actions {
            margin-top: 1.5rem;
        }
        .tab-content {
        overflow-x: auto;
        white-space: nowrap;
        }

    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</x-app-layout>
