<?php

namespace App\Http\Controllers;

use App\Models\Leverancier;
use App\Models\Magazijn;
use App\Models\Product;
use App\Models\ProductPerLeverancier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeveringController extends Controller
{
    /**
     * Detailscherm Levering Informatie.
     * Ondersteunt Scenario 01 (voorradig) en Scenario 02 (geen voorraad, redirect na 4 sec).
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

        $magazijn = Magazijn::getByProductId($productId);
        $leverancier = Leverancier::getLeverancierByProductId($productId);
        $leveringen = ProductPerLeverancier::getDeliveriesByProductId($productId);

        // Bepaal of er voorraad aanwezig is in het magazijn
        // Scenario 02 treedt op wanneer AantalAanwezig NULL is of gelijk aan 0
        $hasStock = ($magazijn && $magazijn->AantalAanwezig !== null && (int)$magazijn->AantalAanwezig > 0);

        $eerstvolgendeLevering = null;
        if (!$hasStock) {
            $eerstvolgendeDatum = ProductPerLeverancier::getNextExpectedDeliveryDate($productId);
            if ($eerstvolgendeDatum) {
                // Formatteer naar d-m-Y (bijv. 30-10-2024)
                $eerstvolgendeLevering = date('d-m-Y', strtotime($eerstvolgendeDatum));
            }
        }

        return view('magazijn.levering', [
            'product' => $product,
            'magazijn' => $magazijn,
            'leverancier' => $leverancier,
            'leveringen' => $leveringen,
            'hasStock' => $hasStock,
            'eerstvolgendeLevering' => $eerstvolgendeLevering,
        ]);
    }

    /**
     * User Story 02: Formulier detailscherm Levering product (Wireframe-04).
     *
     * @param int $leverancierId
     * @param int $productId
     */
    public function create(int $leverancierId, int $productId)
    {
        $leverancier = Leverancier::getLeverancierById($leverancierId);
        $product = Product::getProductById($productId);

        if (!$leverancier || !$product) {
            abort(404, 'Leverancier of product niet gevonden');
        }

        return view('levering.create', [
            'leverancier' => $leverancier,
            'product' => $product,
        ]);
    }

    /**
     * User Story 02: Sla een nieuwe levering op voor een product geleverd door een leverancier.
     * Scenario 01: Product is actief -> levering opslaan via Stored Procedure & voorraad verhogen.
     * Scenario 02: Product is inactief -> melding tonen en 4 seconden redirect naar Geleverde producten.
     *
     * @param Request $request
     * @param int $leverancierId
     * @param int $productId
     */
    public function store(Request $request, int $leverancierId, int $productId)
    {
        $leverancier = Leverancier::getLeverancierById($leverancierId);
        $product = Product::getProductById($productId);

        if (!$leverancier || !$product) {
            abort(404, 'Leverancier of product niet gevonden');
        }

        $request->validate([
            'aantal' => 'required|integer|min:1',
            'datum_eerstvolgende_levering' => 'nullable|date',
        ]);

        // Scenario 02: Product wordt niet meer geproduceerd (IsActief is false)
        if (!Product::isProductActief($productId)) {
            $errorMessage = "Het product {$product->Naam} van de leverancier {$leverancier->Naam} wordt niet meer geproduceerd";

            return view('levering.create', [
                'leverancier' => $leverancier,
                'product' => $product,
                'inactiveError' => $errorMessage,
                'redirectSeconds' => 4,
                'redirectUrl' => route('leverancier.producten', $leverancierId),
            ]);
        }

        // Scenario 01: Product is actief -> nieuwe levering opslaan via Stored Procedure
        ProductPerLeverancier::addProductLevering(
            $leverancierId,
            $productId,
            (int)$request->input('aantal'),
            $request->input('datum_eerstvolgende_levering')
        );

        return redirect()->route('leverancier.producten', $leverancierId)
            ->with('success', "Levering van {$request->input('aantal')} eenheden {$product->Naam} succesvol verwerkt.");
    }
}
