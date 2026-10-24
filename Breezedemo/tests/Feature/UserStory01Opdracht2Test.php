<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase;

class UserStory01Opdracht2Test extends TestCase
{
    /**
     * Test dat niet-ingelogde gebruikers worden omgeleid naar login voor /leveranciers.
     */
    public function test_guest_is_redirected_to_login_from_leveranciers(): void
    {
        $response = $this->get('/leveranciers');
        $response->assertRedirect('/login');
    }

    /**
     * User Story 01 - Scenario 01:
     * Informatieoverzicht inzien van de verschillende leveranciers gesorteerd op
     * het veld 'Aantal verschillende producten' aflopend (Wireframe-01).
     */
    public function test_user_story_01_scenario_01_leveranciers_sorted_by_products_desc(): void
    {
        $user = User::first() ?? User::factory()->create();
        $response = $this->actingAs($user)->get('/leveranciers');

        $response->assertStatus(200);
        $response->assertSee('Overzicht Leveranciers');
        $response->assertSee('Venco');
        $response->assertSee('Astra Sweets');
        $response->assertSee('Haribo');
        $response->assertSee('De Bron');
        $response->assertSee('Basset');
        $response->assertSee('Quality Street');

        // Basset heeft 1 product, Quality Street heeft 0 producten.
        // Basset moet vóór Quality Street in de HTML voorkomen (aflopend).
        $content = $response->getContent();
        $posBasset = strpos($content, 'Basset');
        $posQualityStreet = strpos($content, 'Quality Street');

        $this->assertTrue($posBasset !== false, 'Basset moet aanwezig zijn in het overzicht.');
        $this->assertTrue($posQualityStreet !== false, 'Quality Street moet aanwezig zijn in het overzicht.');
        $this->assertTrue($posBasset < $posQualityStreet, 'Basset (1 product) moet voor Quality Street (0 producten) staan.');
    }

    /**
     * User Story 01 - Scenario 01:
     * Klik op box-icoon toont het detailscherm Geleverde producten (Wireframe-02)
     * met leveranciergegevens en producten gesorteerd op 'Aantal in Magazijn' aflopend.
     */
    public function test_user_story_01_scenario_01_venco_delivered_products_sorted_by_stock_desc(): void
    {
        $user = User::first() ?? User::factory()->create();
        $response = $this->actingAs($user)->get('/leverancier/1/producten');

        $response->assertStatus(200);
        $response->assertSee('Geleverde producten');
        // Leveranciergegevens boven tabel
        $response->assertSee('Venco');
        $response->assertSee('Bert van Linge');
        $response->assertSee('L1029384719');
        $response->assertSee('06-28493827');

        // Producten van Venco
        $response->assertSee('Mintnopjes');
        $response->assertSee('Schoolkrijt');
        $response->assertSee('Honingdrop');

        // Aantallen in voorraad
        $mintnopjesStock = (string) \App\Models\Magazijn::getByProductId(1)->AantalAanwezig;
        $response->assertSee($mintnopjesStock);
        $response->assertSee('400');
        $response->assertSee('1');

        // Controleer sortering Aantal in Magazijn aflopend: Mintnopjes (453) -> Schoolkrijt (400) -> Honingdrop (1)
        $content = $response->getContent();
        $posMintnopjes = strpos($content, 'Mintnopjes');
        $posSchoolkrijt = strpos($content, 'Schoolkrijt');
        $posHoningdrop = strpos($content, 'Honingdrop');

        $this->assertTrue($posMintnopjes < $posSchoolkrijt, 'Mintnopjes (453) moet voor Schoolkrijt (400) getoond worden.');
        $this->assertTrue($posSchoolkrijt < $posHoningdrop, 'Schoolkrijt (400) moet voor Honingdrop (1) getoond worden.');
    }

    /**
     * User Story 01 - Scenario 02:
     * Leverancier heeft tot nu toe geen producten geleverd aan Jamin (Quality Street).
     * Toont melding (Wireframe-03) en redirect na 3 seconden naar Overzicht leveranciers.
     */
    public function test_user_story_01_scenario_02_quality_street_no_products_delivered_redirect(): void
    {
        $user = User::first() ?? User::factory()->create();
        $response = $this->actingAs($user)->get('/leverancier/6/producten');

        $response->assertStatus(200);
        $response->assertSee('Geleverde producten');
        // Leveranciergegevens
        $response->assertSee('Quality Street');
        $response->assertSee('Johan Nooij');
        $response->assertSee('L1029234586');
        $response->assertSee('06-23458456');

        // Exacte melding conform Scenario 02
        $response->assertSee('Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin');

        // 3 seconden refresh header
        $response->assertSee('content="3;url=', false);
    }
}
