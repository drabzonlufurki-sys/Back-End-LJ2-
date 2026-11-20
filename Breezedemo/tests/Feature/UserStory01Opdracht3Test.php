<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Leverancier;
use Tests\TestCase;

class UserStory01Opdracht3Test extends TestCase
{
    /**
     * Test dat gastgebruikers worden omgeleid naar /login.
     */
    public function test_guest_is_redirected_to_login_for_wijzigen_screens(): void
    {
        $response = $this->get('/leveranciers/wijzigen');
        $response->assertRedirect('/login');

        $responseDetails = $this->get('/leverancier/2/details');
        $responseDetails->assertRedirect('/login');

        $responseEdit = $this->get('/leverancier/2/edit');
        $responseEdit->assertRedirect('/login');
    }

    /**
     * User Story 01 - Wireframe-01 & Wireframe-02:
     * Overzicht leveranciers voor wijzigen met server-side pagination (max 4 records per pagina).
     */
    public function test_overzicht_wijzigen_shows_paginated_leveranciers_max_4(): void
    {
        $user = User::first() ?? User::factory()->create();

        // Pagina 1: moet max 4 records tonen
        $response = $this->actingAs($user)->get('/leveranciers/wijzigen?page=1');
        $response->assertStatus(200);
        $response->assertSee('Overzicht Leveranciers');
        $response->assertSee('Naam');
        $response->assertSee('Contactpersoon');
        $response->assertSee('Leveranciernummer');
        $response->assertSee('Mobiel');
        $response->assertSee('Leverancier Details');

        // Pagina 1 bevat Venco, Astra Sweets, Haribo, Basset
        $response->assertSee('Venco');
        $response->assertSee('Astra Sweets');
        $response->assertSee('Haribo');
        $response->assertSee('Basset');

        // Pagina 2: bevat De Bron en Quality Street
        $responsePage2 = $this->actingAs($user)->get('/leveranciers/wijzigen?page=2');
        $responsePage2->assertStatus(200);
        $responsePage2->assertSee('De Bron');
        $responsePage2->assertSee('Quality Street');
    }

    /**
     * User Story 01 - Wireframe-03:
     * Detailscherm Leverancier Details toont alle 8 velden inclusief adresgegevens.
     */
    public function test_leverancier_details_shows_all_fields(): void
    {
        $user = User::first() ?? User::factory()->create();

        // Venco heeft Id 1
        $response = $this->actingAs($user)->get('/leverancier/1/details');
        $response->assertStatus(200);
        $response->assertSee('Leverancier Details');
        $response->assertSee('Venco');
        $response->assertSee('Bert van Linge');
        $response->assertSee('L1029384719');
        $response->assertSee('06-28493827');
        $response->assertSee('Van Gilslaan');
        $response->assertSee('34');
        $response->assertSee('1045CB');
        $response->assertSee('Hilvarenbeek');
        $response->assertSee('Wijzig');
    }

    /**
     * User Story 01 - Scenario 01:
     * Leveranciergegevens succesvol wijzigen voor Astra Sweets:
     * Mobiel -> 06-39398825, Straatnaam -> Den Dolderlaan.
     * Melding: "De wijzigingen zijn doorgevoerd" en 3s redirect.
     */
    public function test_scenario_01_update_astra_sweets_success(): void
    {
        $user = User::first() ?? User::factory()->create();

        $postData = [
            'naam' => 'Astra Sweets',
            'contactpersoon' => 'Jasper del Monte',
            'leveranciernummer' => 'L1029284315',
            'mobiel' => '06-39398825',
            'straat' => 'Den Dolderlaan',
            'huisnummer' => '2',
            'postcode' => '1067RC',
            'stad' => 'Utrecht',
        ];

        $response = $this->actingAs($user)->post('/leverancier/2/update', $postData);
        $response->assertStatus(200);
        $response->assertSee('De wijzigingen zijn doorgevoerd');
        $response->assertSee('content="3;url=', false);

        // Controleer of de gegevens in de database zijn bijgewerkt
        $details = Leverancier::getLeverancierDetailsById(2);
        $this->assertEquals('06-39398825', $details->Mobiel);
        $this->assertEquals('Den Dolderlaan', $details->Straat);
    }

    /**
     * User Story 01 - Scenario 02:
     * Leveranciergegevens niet kunnen wijzigen voor De Bron (Id 5):
     * Mobiel veranderen in 06-39398825 (reeds in gebruik door Astra Sweets).
     * Melding: "Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"
     * en 3s redirect.
     */
    public function test_scenario_02_update_de_bron_technical_error(): void
    {
        $user = User::first() ?? User::factory()->create();

        // Eerst zorgen dat Astra Sweets mobiel 06-39398825 heeft
        Leverancier::updateLeverancierEnContact(
            2,
            'Astra Sweets',
            'Jasper del Monte',
            'L1029284315',
            '06-39398825',
            'Den Dolderlaan',
            '2',
            '1067RC',
            'Utrecht'
        );

        // De Bron probeert nu hetzelfde mobiele nummer in te voeren
        $postData = [
            'naam' => 'De Bron',
            'contactpersoon' => 'Remco Veenstra',
            'leveranciernummer' => 'L1023857736',
            'mobiel' => '06-39398825', // Duplicate!
            'straat' => 'Leon van Bonstraat',
            'huisnummer' => '213',
            'postcode' => '145XC',
            'stad' => 'Lunteren',
        ];

        $response = $this->actingAs($user)->post('/leverancier/5/update', $postData);
        $response->assertStatus(200);
        $response->assertSee('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens');
        $response->assertSee('content="3;url=', false);

        // Controleer dat De Bron NIET is gewijzigd naar het dubbele mobiele nummer
        $details = Leverancier::getLeverancierDetailsById(5);
        $this->assertNotEquals('06-39398825', $details->Mobiel);
    }
}
