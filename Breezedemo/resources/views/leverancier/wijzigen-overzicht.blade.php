<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Overzicht Leveranciers') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Jamin Magazijnbeheer &bull; Wijzigen leveranciergegevens (maximaal 4 records per pagina)
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                home
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Intro Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-amber-500">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Overzicht Leveranciers
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Klik op het pen-icoon in de kolom <strong>Leverancier Details</strong> om de gegevens van een leverancier in te zien en te wijzigen.
                        </p>
                    </div>
                    <div class="text-sm text-gray-500">
                        Totaal leveranciers: <span class="font-bold text-gray-800">{{ $leveranciers->total() }}</span> (Pagina {{ $leveranciers->currentPage() }} van {{ $leveranciers->lastPage() }})
                    </div>
                </div>
            </div>

            <!-- Tabel Card (Wireframe-02) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs font-semibold">
                            <tr>
                                <th scope="col" class="px-6 py-4">Naam</th>
                                <th scope="col" class="px-6 py-4">Contactpersoon</th>
                                <th scope="col" class="px-6 py-4">Leveranciernummer</th>
                                <th scope="col" class="px-6 py-4">Mobiel</th>
                                <th scope="col" class="px-6 py-4 text-center">Leverancier Details</th>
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
                                        <a href="{{ route('leverancier.details', $leverancier->Id) }}"
                                           title="Details van {{ $leverancier->Naam }}"
                                           aria-label="Details van {{ $leverancier->Naam }}"
                                           class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white transition-all shadow-sm border border-amber-200">
                                            <!-- Pen / Wijzig Icoon (Wireframe-02) -->
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Geen leveranciers gevonden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Server-Side Pagination (Max 4 records) & Home knop -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="w-full sm:w-auto">
                        {{ $leveranciers->links() }}
                    </div>
                    <div>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                            home
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
