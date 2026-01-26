<x-app-layout>
      
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Liste des Plans Pluriannuels de Marchés (PPMs)') }}
        </h2>
    </x-slot>

    <div >
        {{-- HEADER --}}
        <section class="content-header">
                
               <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h3>Tableau de suivi en temps réel des PPAs publics</h3>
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
                 <!-- Button trigger modal -->
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
                  <i class="fas fa-plus me-1"></i> Créer un nouveau PPM
                </button><br><br>
        </section>
              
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

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('ppm.store') }}" method="POST" enctype="multipart/form-data" id="buySellModal">
                    @csrf
                    <div class="mb-3">
                        <label for="numero_ordre" class="form-label">Numéro d'ordre</label>
                        <input type="number" class="form-control" name="numero_ordre" id="numero_ordre"  value="{{ old('numero_ordre') }}">
                        
                    </div>
                    <div class="mb-3">
                        <label for="realisations_fr" class="form-label">Realisations</label>
                        <input type="text" class="form-control" name="realisations_fr" id="realisations_fr" value="{{ old('realisations_fr') }}">
                    </div>  
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Enregitrer</button>
                    </div>
                    </div>
                </form>

               
            </div>
        </div>
        </div>

        <!-- Modal HTML structure can be added here -->
        <div >
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <!-- Contenu de la page PPM -->
                        
                        <table class="table-auto w-full">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Nom du PPM</th>
                                    <th class="px-4 py-2">Année</th>
                                    <th class="px-4 py-2">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $ide = 1;
                                @endphp
                                @foreach ($ppms as $ppm)
                            
                                    <tr>
                                        <td class="border px-4 py-2">{{ $ide }}</td>
                                        <td class="border px-4 py-2">{{ $ppm->numero_ordre }}</td>
                                        <td class="border px-4 py-2">{{ $ppm->realisations_fr }}</td>
                                        <td class="border px-4 py-2">
                                            <a href="#" class="text-blue-500" class="btn btn-warning btn-sm"> Voir <i class="fas fa-eye"></i></a>
                                            <a href="#" class="text-green-500 ml-2" class="btn btn-warning btn-sm"> Éditer <i class="fas fa-edit"></i></a>
                                            <a href="#" data-bs-toggle="modal" data-target="#deleteModal{{$ppm->id}}"> @include('ppm.delete')</a>
                                        </td>
                                    </tr>
                                @php
                                $ide += 1;
                                @endphp
                                @endforeach       
                            </tbody>
                        </table>
                        {{ $ppms->links() }}
                    </div>
                </div>
            </div>
        </div>
        </section>

       

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous">
    </script>
</x-app-layout>   