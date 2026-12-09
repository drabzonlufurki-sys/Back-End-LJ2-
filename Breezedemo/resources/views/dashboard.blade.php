<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Welkom in het Jamin Magazijnsysteem</h3>
                            <p class="text-sm text-gray-600 mt-1">Beheer en bekijk de voorraad, leveringsinformatie, allergenen en leveranciers.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('magazijn.index') }}" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 transition shadow">
                                Overzicht Magazijn Jamin &rarr;
                            </a>
                            <a href="{{ route('leverancier.index') }}" class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 active:bg-amber-800 transition shadow">
                                Overzicht Leveranciers &rarr;
                            </a>
                            <a href="{{ route('leverancier.wijzigen.overzicht') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 transition shadow">
                                Wijzigen Leveranciers &rarr;
                            </a>
                            <a href="{{ route('allergenen.overzicht') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 active:bg-emerald-800 transition shadow">
                                Overzicht Allergenen &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Wireframe-01: Manager Homepage Directe Links -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Manager Beheerpaneel</h3>
                <p class="text-sm text-gray-600 mb-4">Selecteer een beheeroptie om direct aan de slag te gaan:</p>
                <div class="flex flex-wrap gap-6">
                    <a href="{{ route('leverancier.wijzigen.overzicht') }}" class="inline-flex items-center text-base font-semibold text-blue-600 hover:text-blue-800 underline decoration-2 underline-offset-4">
                        Wijzigen Leveranciers
                    </a>
                    <a href="{{ route('allergenen.overzicht') }}" class="inline-flex items-center text-base font-semibold text-emerald-600 hover:text-emerald-800 underline decoration-2 underline-offset-4">
                        Overzicht Allergenen
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
