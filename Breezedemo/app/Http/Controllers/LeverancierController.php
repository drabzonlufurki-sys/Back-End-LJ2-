<?php

namespace App\Http\Controllers;

use App\Models\Leverancier;
use App\Models\ProductPerLeverancier;
use Illuminate\Http\Request;

class LeverancierController extends Controller
{
    /**
     * User Story 01 - Scenario 01:
     * Toon het overzicht van alle leveranciers (Wireframe-01).
     * Gesorteerd op het veld 'Aantal verschillende producten' aflopend.
     */
    public function index()
    {
        $leveranciers = Leverancier::getLeveranciersOverzicht();

        return view('leverancier.index', [
            'leveranciers' => $leveranciers,
        ]);
    }

    /**
     * User Story 01 - Scenario 01 & Scenario 02:
     * Toon de geleverde verschillende producten van een specifieke leverancier.
     * - Indien producten aanwezig: Wireframe-02 (gesorteerd op Aantal in Magazijn aflopend).
     * - Indien geen producten geleverd: Wireframe-03 (melding en redirect na 3 seconden).
     *
     * @param int $leverancierId
     */
    public function producten(int $leverancierId)
    {
        $leverancier = Leverancier::getLeverancierById($leverancierId);

        if (!$leverancier) {
            abort(404, 'Leverancier niet gevonden');
        }

        $producten = ProductPerLeverancier::getGeleverdeProductenByLeverancier($leverancierId);

        return view('leverancier.producten', [
            'leverancier' => $leverancier,
            'producten' => $producten,
        ]);
    }
}
