<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\Leverancier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class AllergeenController extends Controller
{
    /**
     * Opdracht 01:
     * Detailscherm Overzicht Allergenen voor een gekozen product.
     * Ondersteunt Scenario 01 (allergenen aanwezig) en Scenario 02 (geen allergenen, 4 sec redirect).
     *
     * @param int $productId
     * @return View
     */
    public function show(int $productId): View
    {
        $product = Product::getProductById($productId);
        if (!$product) {
            abort(404, 'Product niet gevonden');
        }

        // Haal allergenen op gesorteerd op Naam oplopend (Scenario 01)
        $allergenen = Allergeen::getAllergenenByProductId($productId);

        // Bepaal of er allergenen aanwezig zijn
        $hasAllergens = (count($allergenen) > 0);

        return view('magazijn.allergenen', [
            'product' => $product,
            'allergenen' => $allergenen,
            'hasAllergens' => $hasAllergens,
        ]);
    }

    /**
     * Opdracht 04 - User Story 01 (Scenario 01):
     * Toon het overzicht van producten die allergenen bevatten (gesorteerd A-Z op productnaam).
     * Ondersteunt filteren op geselecteerd allergeen via keuzelijst en server-side pagination (max 4 records).
     *
     * @param Request $request
     * @return View
     */
    public function overzicht(Request $request): View
    {
        $validated = $request->validate([
            'allergeen_id' => 'nullable|integer|min:1',
        ]);

        $selectedAllergeenId = isset($validated['allergeen_id']) ? (int)$validated['allergeen_id'] : null;

        $perPage = 4;
        $currentPage = max(1, (int)$request->query('page', 1));
        $offset = ($currentPage - 1) * $perPage;

        $allergenen = Allergeen::getAllAllergenen();
        $total = Allergeen::getProductenMetAllergenenCount($selectedAllergeenId);
        $items = Allergeen::getProductenMetAllergenen($selectedAllergeenId, $perPage, $offset);

        $producten = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => route('allergenen.overzicht'),
                'query' => $request->query(),
            ]
        );

        return view('allergenen.overzicht', [
            'allergenen' => $allergenen,
            'producten' => $producten,
            'selectedAllergeenId' => $selectedAllergeenId,
        ]);
    }

    /**
     * Opdracht 04 - User Story 01 (Scenario 02 & Scenario 03):
     * Toon de leveranciergegevens van een product met een allergeen (Wireframe-03 & Wireframe-04).
     * Indien geen adresgegevens gekoppeld zijn (ContactId is NULL), toont de view de mededeling.
     *
     * @param int $productId
     * @return View
     */
    public function leverancierInfo(int $productId): View
    {
        $product = Product::getProductById($productId);
        if (!$product) {
            abort(404, 'Product niet gevonden');
        }

        $leverancier = Leverancier::getLeverancierGegevensByProductId($productId);
        if (!$leverancier) {
            abort(404, 'Leveranciergegevens niet gevonden voor dit product');
        }

        return view('allergenen.leverancier', [
            'product' => $product,
            'leverancier' => $leverancier,
        ]);
    }
}
