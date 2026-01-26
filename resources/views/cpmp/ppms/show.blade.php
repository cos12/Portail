@extends('cpmp.layouts.app')
@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $ppm->libelle }}</h1>
            <p class="mt-1 text-sm text-gray-500">{{ $ppm->code }} - {{ $ppm->annee }}</p>
        </div>
        <a href="{{ route('cpmp.ppms.edit', $ppm) }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
            Modifier PPM
        </a>
    </div>

    {{-- Section KPI --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        @foreach($kpisActuels as $kpi)
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                     {{ $kpi->valeur >= 80 ? 'bg-green-100 text-green-800' : 
                                        ($kpi->valeur >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ number_format($kpi->valeur, 1) }}%
                        </span>
                    </div>
                    <div class="ml-4 flex items-baseline flex-grow">
                        <h6 class="text-sm font-semibold text-gray-900 truncate">{{ $kpi->libelle_kpi }}</h6>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Activités --}}
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Activités du PPM</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activité</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Période</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avancement</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($ppm->activites as $activite)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $activite->libelle }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $activite->date_debut->format('d/m') }} - {{ $activite->date_fin->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold 
                                               rounded-full {{ $activite->couleur_statut }}">
                                        {{ ucfirst($activite->statut) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="w-24 bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" 
                                             style="width: {{ $activite->avancement }}%; "></div>
                                    </div>
                                    {{ $activite->avancement }}%
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Aucune activité</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Historique KPI --}}
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Évolution des KPI</h3>
                <div class="space-y-4">
                    @foreach($ppm->kpis->groupBy('code_kpi') as $code => $kpisGroupe)
                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">{{ $kpisGroupe->first()->libelle_kpi }}</h4>
                        <div class="flex space-x-4">
                            @foreach($kpisGroupe->take(6)->reverse() as $kpi)
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-900">{{ number_format($kpi->valeur, 1) }}%</div>
                                <div class="text-xs text-gray-500">{{ $kpi->periode }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
