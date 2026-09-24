<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase;

class UserStory02Test extends TestCase
{
    /**
     * User Story 02 - Scenario 01:
     * Inzien allergeneninformatie van product Zoute Ruitjes (met allergenen).
     * Boven de tabel: Naam Product en Barcode.
     * Rijen gesorteerd op Naam oplopend.
     */
    public function test_user_story_02_scenario_01_zoute_ruitjes_allergens_sorted_by_name(): void
    {
        $user = User::first() ?? User::factory()->create();
        $response = $this->actingAs($user)->get('/magazijn/allergenen/13');

        $response->assertStatus(200);
        $response->assertSee('Overzicht Allergenen');
        // Controleer velden boven de tabel
        $response->assertSee('Zoute Ruitjes');
        $response->assertSee('8719587323256');

        // Controleer allergenen
        $response->assertSee('Gluten');
        $response->assertSee('Dit product bevat gluten');
        $response->assertSee('Lactose');
        $response->assertSee('Dit product bevat lactose');
        $response->assertSee('Soja');
        $response->assertSee('Dit product bevat soja');

        // Controleer oplopende volgorde in de HTML (Gluten -> Lactose -> Soja)
        $content = $response->getContent();
        $posGluten = strpos($content, 'Gluten');
        $posLactose = strpos($content, 'Lactose');
        $posSoja = strpos($content, 'Soja');

        $this->assertTrue($posGluten < $posLactose, 'Gluten moet voor Lactose getoond worden.');
        $this->assertTrue($posLactose < $posSoja, 'Lactose moet voor Soja getoond worden.');
    }

    /**
     * User Story 02 - Scenario 02:
     * Product Cola Flesjes bevat geen allergenen.
     * Toont melding en 4 seconden automatische redirect.
     */
    public function test_user_story_02_scenario_02_cola_flesjes_no_allergens_redirect(): void
    {
        $user = User::first() ?? User::factory()->create();
        $response = $this->actingAs($user)->get('/magazijn/allergenen/5');

        $response->assertStatus(200);
        $response->assertSee('Overzicht Allergenen');
        // Controleer velden boven de tabel
        $response->assertSee('Cola Flesjes');
        $response->assertSee('8719587321237');

        // Exacte tekst conform scenario 02
        $response->assertSee('In dit product zitten geen stoffen die een allergische reactie kunnen veroorzaken');

        // Controleer 4 seconden meta refresh redirect
        $response->assertSee('content="4;url=', false);
    }
}
