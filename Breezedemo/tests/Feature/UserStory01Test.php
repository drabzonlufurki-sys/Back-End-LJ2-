<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase;

class UserStory01Test extends TestCase
{
    /**
     * Test dat niet-ingelogde gebruikers worden doorverwezen naar de login pagina.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/magazijn');
        $response->assertRedirect('/login');
    }

    /**
     * Test Overzicht Magazijn Jamin toont producten gesorteerd op Barcode oplopend.
     */
    public function test_authenticated_user_can_view_magazijn_sorted_by_barcode(): void
    {
        $user = User::first() ?? User::factory()->create();
        $response = $this->actingAs($user)->get('/magazijn');

        $response->assertStatus(200);
        $response->assertSee('Overzicht Magazijn Jamin');
        $response->assertSee('Mintnopjes');
        $response->assertSee('8719587231278');
        $response->assertSee('Zoute Ruitjes');
        $response->assertSee('8719587323256');
    }

    /**
     * User Story 01 - Scenario 01:
     * Inzien leveringsinformatie van Mintnopjes (voorradig).
     */
    public function test_user_story_01_scenario_01_mintnopjes_delivery_info(): void
    {
        $user = User::first() ?? User::factory()->create();
        $response = $this->actingAs($user)->get('/magazijn/levering/1');

        $response->assertStatus(200);
        $response->assertSee('Levering Informatie');
        // Controleer leveranciergegevens boven de tabel
        $response->assertSee('Venco');
        $response->assertSee('Bert van Linge');
        $response->assertSee('L1029384719');
        $response->assertSee('06-28493827');
        // Controleer leveringsdata
        $response->assertSee('09-10-2024');
        $response->assertSee('16-10-2024');
        $response->assertSee('18-10-2024');
        $response->assertSee('25-10-2024');
    }

    /**
     * User Story 01 - Scenario 02:
     * Winegums heeft geen voorraad (AantalAanwezig is NULL), melding en 4 seconden redirect.
     */
    public function test_user_story_01_scenario_02_winegums_out_of_stock_redirect(): void
    {
        $user = User::first() ?? User::factory()->create();
        $response = $this->actingAs($user)->get('/magazijn/levering/10');

        $response->assertStatus(200);
        $response->assertSee('Levering Informatie');
        $response->assertSee('Er is van dit product op dit moment geen voorraad aanwezig, de verwachte eerstvolgende levering is:');
        $response->assertSee('30-10-2024');
        // Controleer 4 seconden meta refresh
        $response->assertSee('content="4;url=', false);
    }
}
