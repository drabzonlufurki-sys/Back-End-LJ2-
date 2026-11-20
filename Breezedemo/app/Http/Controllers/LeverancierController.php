<?php

namespace App\Http\Controllers;

use App\Models\Leverancier;
use App\Models\ProductPerLeverancier;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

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

    /**
     * Opdracht 03 - User Story 01:
     * Overzicht Leveranciers voor het wijzigen van leveranciergegevens (Wireframe-02).
     * Bevat server-side pagination met een maximum van 4 records per pagina.
     *
     * @param Request $request
     */
    public function overzichtWijzigen(Request $request)
    {
        $perPage = 4;
        $currentPage = max(1, (int)$request->query('page', 1));
        $offset = ($currentPage - 1) * $perPage;

        $total = Leverancier::getLeveranciersCount();
        $items = Leverancier::getLeveranciersPaginated($perPage, $offset);

        $leveranciers = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => route('leverancier.wijzigen.overzicht'),
                'query' => $request->query(),
            ]
        );

        return view('leverancier.wijzigen-overzicht', [
            'leveranciers' => $leveranciers,
        ]);
    }

    /**
     * Opdracht 03 - User Story 01:
     * Toon het detailscherm van één leverancier met adresgegevens (Wireframe-03).
     *
     * @param int $id
     */
    public function details(int $id)
    {
        $leverancier = Leverancier::getLeverancierDetailsById($id);

        if (!$leverancier) {
            abort(404, 'Leverancier niet gevonden');
        }

        return view('leverancier.details', [
            'leverancier' => $leverancier,
        ]);
    }

    /**
     * Opdracht 03 - User Story 01:
     * Toon het wijzigingsformulier voor een leverancier en diens contactgegevens (Wireframe-04).
     *
     * @param int $id
     */
    public function edit(int $id)
    {
        $leverancier = Leverancier::getLeverancierDetailsById($id);

        if (!$leverancier) {
            abort(404, 'Leverancier niet gevonden');
        }

        return view('leverancier.edit', [
            'leverancier' => $leverancier,
        ]);
    }

    /**
     * Opdracht 03 - User Story 01:
     * Verwerk de wijziging van leverancier- en contactgegevens.
     * Scenario 01: Wijzigingen succesvol doorgevoerd -> melding en 3s redirect naar Leverancier Details.
     * Scenario 02: Technische storing (bijv. duplicaat mobiel nummer) -> foutmelding en 3s redirect naar Leverancier Details.
     *
     * @param Request $request
     * @param int $id
     */
    public function update(Request $request, int $id)
    {
        $leverancier = Leverancier::getLeverancierDetailsById($id);

        if (!$leverancier) {
            abort(404, 'Leverancier niet gevonden');
        }

        $request->validate([
            'naam' => 'required|string|max:50',
            'contactpersoon' => 'required|string|max:50',
            'leveranciernummer' => 'required|string|max:20',
            'mobiel' => 'required|string|max:15',
            'straat' => 'required|string|max:50',
            'huisnummer' => 'required|string|max:10',
            'postcode' => 'required|string|max:10',
            'stad' => 'required|string|max:50',
        ]);

        try {
            Leverancier::updateLeverancierEnContact(
                $id,
                $request->input('naam'),
                $request->input('contactpersoon'),
                $request->input('leveranciernummer'),
                $request->input('mobiel'),
                $request->input('straat'),
                $request->input('huisnummer'),
                $request->input('postcode'),
                $request->input('stad')
            );

            $updatedLeverancier = Leverancier::getLeverancierDetailsById($id);

            return view('leverancier.edit', [
                'leverancier' => $updatedLeverancier,
                'successMessage' => 'De wijzigingen zijn doorgevoerd',
                'redirectSeconds' => 3,
                'redirectUrl' => route('leverancier.details', $id),
            ]);
        } catch (\Throwable $e) {
            return view('leverancier.edit', [
                'leverancier' => $leverancier,
                'errorMessage' => 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens',
                'redirectSeconds' => 3,
                'redirectUrl' => route('leverancier.details', $id),
            ]);
        }
    }
}
