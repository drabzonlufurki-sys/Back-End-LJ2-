<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    {{ __('Leverancier Details') }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Details van leverancier {{ $leverancier->Naam }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('leverancier.wijzigen.overzicht') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                    terug
                </a>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-md transition shadow-sm">
                    home
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Detail Card (Wireframe-03) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-amber-500">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Leverancier Details
                    </h3>
                </div>

                <div class="divide-y divide-gray-100">
                    <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 hover:bg-gray-50/50">
                        <dt class="text-sm font-semibold text-gray-600">Naam</dt>
                        <dd class="text-sm font-bold text-gray-900 sm:col-span-2">{{ $leverancier->Naam }}</dd>
                    </div>

                    <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 hover:bg-gray-50/50">
                        <dt class="text-sm font-semibold text-gray-600">Contactpersoon</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2">{{ $leverancier->ContactPersoon }}</dd>
                    </div>

                    <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 hover:bg-gray-50/50">
                        <dt class="text-sm font-semibold text-gray-600">Leveranciernummer</dt>
                        <dd class="text-sm font-mono text-gray-900 sm:col-span-2">
                            <span class="inline-block bg-gray-100 px-2 py-0.5 rounded text-xs border border-gray-200">
                                {{ $leverancier->LeverancierNummer }}
                            </span>
                        </dd>
                    </div>

                    <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 hover:bg-gray-50/50">
                        <dt class="text-sm font-semibold text-gray-600">Mobiel</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2">{{ $leverancier->Mobiel }}</dd>
                    </div>

                    <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 hover:bg-gray-50/50">
                        <dt class="text-sm font-semibold text-gray-600">Straatnaam</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2">{{ $leverancier->Straat }}</dd>
                    </div>

                    <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 hover:bg-gray-50/50">
                        <dt class="text-sm font-semibold text-gray-600">Huisnummer</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2">{{ $leverancier->Huisnummer }}</dd>
                    </div>

                    <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 hover:bg-gray-50/50">
                        <dt class="text-sm font-semibold text-gray-600">Postcode</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2">{{ $leverancier->Postcode }}</dd>
                    </div>

                    <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 hover:bg-gray-50/50">
                        <dt class="text-sm font-semibold text-gray-600">Stad</dt>
                        <dd class="text-sm text-gray-900 sm:col-span-2">{{ $leverancier->Stad }}</dd>
                    </div>
                </div>

                <!-- Knoppen onderaan (Wireframe-03: [Wijzig] links, [terug] [home] rechts) -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <a href="{{ route('leverancier.edit', $leverancier->Id) }}" class="inline-flex items-center px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-semibold text-sm rounded-md transition shadow">
                            Wijzig
                        </a>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('leverancier.wijzigen.overzicht') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                            terug
                        </a>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                            home
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
