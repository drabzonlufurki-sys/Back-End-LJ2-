<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Overzicht Leveranciers') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Jamin Magazijnbeheer &bull; Leveranciersoverzicht gesorteerd op diversiteit van geleverde producten
                </p>
            </div>
            <a href="{{ route('magazijn.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                &larr; Naar Overzicht Magazijn Jamin
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Introductie Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-amber-500">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Overzicht Leveranciers
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Onderstaand overzicht toont alle geregistreerde leveranciers met het aantal verschillende producten dat zij leveren aan Jamin, gesorteerd op aantal verschillende producten (aflopend).
                        </p>
                    </div>
                    <div class="text-sm text-gray-500">
                        Totaal leveranciers: <span class="font-bold text-gray-800">{{ count($leveranciers) }}</span>
                    </div>
                </div>
            </div>

            <!-- Tabel Card (Wireframe-01) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs font-semibold">
                            <tr>
                                <th scope="col" class="px-6 py-4">Naam leverancier</th>
                                <th scope="col" class="px-6 py-4">Contactpersoon</th>
                                <th scope="col" class="px-6 py-4">Leveranciernummer</th>
                                <th scope="col" class="px-6 py-4">Mobiel</th>
                                <th scope="col" class="px-6 py-4 text-center">Aantal verschillende producten</th>
                                <th scope="col" class="px-6 py-4 text-center">Toon producten</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($leveranciers as $leverancier)
                                <tr class="hover:bg-amber-50/40 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900">
                                        {{ $leverancier->Naam }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $leverancier->ContactPersoon }}
                                    </td>
                                    <td class="px-6 py-4 font-mono text-gray-800">
                                        <span class="inline-block bg-gray-100 px-2 py-0.5 rounded text-xs border border-gray-200">
                                            {{ $leverancier->LeverancierNummer }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $leverancier->Mobiel }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ (int)$leverancier->AantalVerschillendeProducten > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $leverancier->AantalVerschillendeProducten }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('leverancier.producten', $leverancier->Id) }}"
                                           title="Toon producten van {{ $leverancier->Naam }}"
                                           aria-label="Toon producten van {{ $leverancier->Naam }}"
                                           class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white transition-all shadow-sm border border-amber-200">
                                            <!-- Box / Pakket Icoon (Wireframe-01) -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        Geen leveranciers gevonden in het systeem.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
