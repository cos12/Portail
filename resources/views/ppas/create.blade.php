<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-white">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="content-wrapper">
        {{-- HEADER --}}
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h3>Tableau de suivi en temps réel des PPMs publics</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Accueil</a>
                            </li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
        {{--  --}}
        <!-- Button trigger modal -->

        <!---Filtrage option -->
            <div class="collapse mb-3" id="filterPanel">
                <div class="card card-body">
                    <form method="GET" action="{{ route('ppas.index') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="type" class="form-label">Type</label>
                                <input type="text" class="form-control" name="type" placeholder="Filtrer par type">
                            </div>
                            <div class="col-md-4">
                                <label for="service" class="form-label">Service responsable</label>
                                <input type="text" class="form-control" name="service" placeholder="Filtrer par service">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">Appliquer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!---Import-->
            <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('ppas.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="importModalLabel">Importer des PPAs</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="file" class="form-label">Fichier Excel ou CSV</label>
                                    <input type="file" class="form-control" name="file" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-success">Importer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        {{-- BOUTON AJOUT --}}
        <div class="container-fluid">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#buySellModal">
               <i class="fas fa-plus me-1"></i> Créer un PPA
            </button>
        </div>
        <br>

        {{-- TABLE --}}
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div>
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Liste des PPAs</h3>
          
                                <div>
                                    <!-- Bouton Importer -->
                                    <button type="button" class="btn btn-success btn-sm me-2" data-bs-toggle="modal" data-bs-target="#importModal">
                                        <i class="bi bi-upload"></i> Importer
                                    </button>

                                    <!-- Bouton Exporter -->
                                    <a href="{#" class="btn btn-info btn-sm me-2">
                                        <i class="bi bi-download"></i> Exporter
                                    </a>

                                    <!-- Bouton Filtrer -->
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#filterPanel">
                                        <i class="bi bi-funnel"></i> Filtrer
                                    </button>
                                </div>
                            </div>
                             <!-- Bouton Importer -->
               
                            <div >
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Intitulé de l’achat</th>
                                        <th>Type</th>
                                        <th>Montant estimatif</th>
                                        <th>Procédure</th>
                                        <th>Financement</th>
                                        <th>Lancement prévu</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                     @php
                                     $ide = 1;
                                     @endphp
                                    @foreach ($ppas as $ppa)
                                        <tr>
                                            <td>{{ $ide }}</td>
                                            <td>{{ $ppa->Intitule }}</td>
                                            <td>{{ $ppa->type }}</td>
                                            <td>{{ $ppa->montant_estimatif }}</td>
                                            <td>{{ $ppa->procedure }}</td>
                                            <td>{{ $ppa->financement }}</td>
                                            <td>{{ $ppa->lancement_prevu }}</td>
                                            <td>
                                                <button type="button"
                                                        class="btn btn-primary btn-sm btn-view"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#viewModal"
                                                        data-id="{{ $ppa->id }}"
                                                        data-intitule="{{ $ppa->Intitule }}"
                                                        data-type="{{ $ppa->type }}"
                                                        data-montant="{{ $ppa->montant_estimatif }}"
                                                        data-procedure="{{ $ppa->procedure }}"
                                                        data-financement="{{ $ppa->financement }}"
                                                        data-service="{{ $ppa->service_responsable }}"
                                                        data-lancement="{{ $ppa->lancement_prevu }}"
                                                        data-observations="{{ $ppa->observations }}"
                                                        data-created="{{ $ppa->created_at }}">
                                                    Voir
                                                </button>  
                                                <a href="#" class="btn btn-warning btn-sm">Éditer</a>
                                                <button type="button"
                                                        class="btn btn-danger btn-sm" 
                                                        data-bs-toggle="modal"
                                                        data-bs-target="modal-dialog modal-dialog-centered">
                                                    Supprimer
                                                </button>
                                            </td>
                                        </tr>
                                        @php
                                        $ide += 1;
                                        @endphp
                                        
                                    @endforeach
                                    </tbody>
                                        {{ $ppas->links() }}
                                    <tfoot>
                                    <tr>
                                        <th>N°</th>
                                        <th>Intitulé de l’achat</th>
                                        <th>Type</th>
                                        <th>Montant estimatif</th>
                                        <th>Procédure</th>
                                        <th>Financement</th>
                                        <th>Lancement prévu</th>
                                        <th>Actions</th>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div> {{-- card-body --}}
                        </div> {{-- card --}}
                    </div>
                </div>
            </div>
        </section>

        {{-- MODAL + FORM --}}
        <section>
            <div class="modal fade" id="buySellModal" tabindex="-5" aria-labelledby="buySellModal" aria-hidden="true">
                
            <form action="{{ route('ppas.store') }}" method="POST" enctype="multipart/form-data" id="buySellModal">
                @csrf
    
                <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                <h3 class="modal-title" id="buySellModal"> Ajouter une activité </h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="form-grid" style="overflow-x: auto;">
                                <div class="form-group">
                                    <label for="Intitule"class="form-label" Intitulé>Intitule</label>
                                    <input type="text" class="form-control"  id="Intitule" name="Intitule" value="{{ old('Intitule') }}">  
                                </div>

                                <div class="form-group">
                                    <label for="type" class="form-label">Type</label>
                                    <input type="text" class="form-control" id="type" name="type" value="{{ old('type') }}">
                                </div>

                                <div class="form-group">
                                    <label for="montant_estimatif" class="form-label">Montant estimatif</label>
                                    <input type="number" class="form-control" id="montant_estimatif" name="montant_estimatif" value="{{ old('montant_estimatif') }}">
                                </div>

                                <div class="form-group">
                                    <label for="procedure" class="form-label">Procédure</label>
                                    <input type="text" class="form-control" id="procedure" name="procedure" value="{{ old('procedure') }}">
                                </div>

                                <div class="form-group">
                                    <label for="financement" class="form-label">Financement</label>
                                    <input type="text" class="form-control" id="financement" name="financement" value="{{ old('financement') }}">
                                </div>

                                <div class="form-group">
                                    <label for="service_responsable" class="form-label">Service responsable</label>
                                    <input type="text" class="form-control" id="service_responsable" name="service_responsable" value="{{ old('service_responsable') }}">
                                </div>

                                <div class="form-group">
                                    <label for="lancement_prevu" class="form-label">Lancement prévu</label>
                                    <input type="date" class="form-control" id="lancement_prevu" name="lancement_prevu" value="{{ old('lancement_prevu') }}">
                                </div>

                                <div class="form-group">
                                    <label for="observations" class="form-label">Observations</label>
                                    <textarea class="form-control" id="observations" name="observations" rows="3">{{ old('observations') }}</textarea>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Fermer
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    Enregistrer
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </form>

            {{-- ALERTES --}}
            <div class="container mt-4">
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <!-- MODALE DE VISUALISATION -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Détails de l'activité du PPA</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <ul class="list-group">
                        <li class="list-group-item"><strong>Intitulé :</strong> <span id="viewIntitule"></span></li>
                        <li class="list-group-item"><strong>Type :</strong> <span id="viewType"></span></li>
                        <li class="list-group-item"><strong>Montant estimatif :</strong> <span id="viewMontant"></span></li>
                        <li class="list-group-item"><strong>Procédure :</strong> <span id="viewProcedure"></span></li>
                        <li class="list-group-item"><strong>Financement :</strong> <span id="viewFinancement"></span></li>
                        <li class="list-group-item"><strong>Service responsable :</strong> <span id="viewService"></span></li>
                        <li class="list-group-item"><strong>Lancement prévu :</strong> <span id="viewLancement"></span></li>
                        <li class="list-group-item"><strong>Observations :</strong> <span id="viewObservations"></span></li>
                        <li class="list-group-item"><strong>Date de création :</strong> <span id="viewCreated"></span></li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-success" id="btnPrint">Imprimer</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const viewButtons = document.querySelectorAll('.btn-view');
            const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));

            viewButtons.forEach(button => {
                button.addEventListener('click', function () {
                    document.getElementById('viewIntitule').textContent = this.dataset.intitule;
                    document.getElementById('viewType').textContent = this.dataset.type;
                    document.getElementById('viewMontant').textContent = this.dataset.montant;
                    document.getElementById('viewProcedure').textContent = this.dataset.procedure;
                    document.getElementById('viewFinancement').textContent = this.dataset.financement;
                    document.getElementById('viewService').textContent = this.dataset.service;
                    document.getElementById('viewLancement').textContent = this.dataset.lancement;
                    document.getElementById('viewObservations').textContent = this.dataset.observations;
                    document.getElementById('viewCreated').textContent = this.dataset.created;
                });
            });

            // Impression du contenu
            document.getElementById('btnPrint').addEventListener('click', function () {
                let printContents = document.querySelector('#viewModal .modal-body').innerHTML;
                let originalContents = document.body.innerHTML;
                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload();
            });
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous">
    </script>
</x-app-layout>
