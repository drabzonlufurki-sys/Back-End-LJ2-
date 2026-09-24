<?php

namespace App\Http\Controllers;

use App\Models\Magazijn;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MagazijnController extends Controller
{
    /**
     * Toon het scherm Overzicht Magazijn Jamin.
     * Alle aanwezige producten gesorteerd op Barcode oplopend.
     *
     * @return View
     */
    public function index(): View
    {
        $producten = Magazijn::getAllWithProductDetails();

        return view('magazijn.index', [
            'producten' => $producten,
        ]);
    }
}
