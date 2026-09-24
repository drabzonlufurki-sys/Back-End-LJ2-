<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Overzicht Allergenen') }}
            </h2>
            <a href="{{ route('magazijn.index') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-red-600 transition">
                &larr; Terug naar Overzicht Magazijn Jamin
            </a>
        </div>
    </x-slot>

    @if (!$hasAllergens)
        {{-- Automatische doorverwijzing na 4 seconden conform Scenario 02 --}}
        <meta http-equiv="refresh" content="4;url={{ route('magazijn.index') }}">
    @endif

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Productgegevens blok boven de tabel (Naam Product & Barcode) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-red-500">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    Productinformatie
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm max-w-xl">
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Naam Product</span>
                        <span class="text-lg font-bold text-gray-900">{{ $product->Naam }}</span>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-500">Barcode</span>
                        <span class="text-lg font-bold text-gray-900 font-mono">{{ $product->Barcode }}</span>
                    </div>
                </div>
            </div>

            @if ($hasAllergens)
                <!-- Scenario 01: Succesvol allergenenoverzicht, gesorteerd op Naam oplopend -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Aanwezige Allergenen</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Onderstaand overzicht toont alle geregistreerde stoffen die een allergische reactie kunnen veroorzaken, gesorteerd op naam (oplopend).
                        </p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                            <thead class="bg-gray-50 text-gray-600 uppercase tracking-wider text-xs font-semibold">
                                <tr>
                                    <th scope="col" class="px-6 py-4">Naam</th>
                                    <th scope="col" class="px-6 py-4">Omschrijving</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($allergenen as $allergeen)
                                    <tr class="hover:bg-red-50/30 transition-colors">
                                        <td class="px-6 py-4 font-bold text-red-900 flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-red-500 inline-block"></span>
                                            {{ $allergeen->Naam }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-800">
                                            {{ $allergeen->Omschrijving }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('magazijn.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 transition ease-in-out duration-150">
                        Terug naar Overzicht
                    </a>
                </div>

            @else
                <!-- Scenario 02: Geen allergenen, specifieke tekst + 4 seconden redirect -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border-l-4 border-emerald-500">
                    <div class="flex flex-col items-center text-center max-w-2xl mx-auto space-y-4">
                        <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <h3 class="text-xl font-bold text-gray-900">
                            Geen allergenen gevonden voor {{ $product->Naam }}
                        </h3>

                        {{-- Exacte tekst conform Scenario 02 --}}
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-6 py-4 rounded-lg w-full text-base font-semibold shadow-sm">
                            In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken
                        </div>

                        <div class="text-sm text-gray-500 flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Je wordt na <span id="countdown-allergeen" class="font-bold text-gray-800">4</span> seconden automatisch doorverwezen naar de pagina Overzicht Magazijn Jamin...</span>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('magazijn.index') }}" class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white font-medium text-sm rounded-lg hover:bg-red-700 transition shadow">
                                Direct terug naar Overzicht Magazijn Jamin
                            </a>
                        </div>
                    </div>
                </div>

                <script>
                    (function() {
                        let secondsLeft = 4;
                        const countdownEl = document.getElementById('countdown-allergeen');
                        const interval = setInterval(function() {
                            secondsLeft--;
                            if (countdownEl) {
                                countdownEl.textContent = secondsLeft;
                            }
                            if (secondsLeft <= 0) {
                                clearInterval(interval);
                                window.location.href = "{{ route('magazijn.index') }}";
                            }
                        }, 1000);
                    })();
                </script>
            @endif

        </div>
    </div>
</x-app-layout>
