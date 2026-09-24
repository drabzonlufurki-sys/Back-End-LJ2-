<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AllergeenController extends Controller
{
    /**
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
}
