<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class UserStory01Opdracht4Test extends TestCase
{
    /**
     * Test dat niet-ingelogde gebruikers worden omgeleid naar /login.
     */
    public function test_guest_is_redirected_to_login_for_allergenen_overzicht(): void
    {
        $response = $this->get('/allergenen');
        $response->assertRedirect('/login');

        $responseInfo = $this->get('/allergenen/product/12/leverancier');
        $responseInfo->assertRedirect('/login');
    }

    /**
     * Wireframe-01 & Wireframe-02:
     * Overzicht Allergenen link op dashboard en server-side pagination (max 4 records per pagina) A-Z gesorteerd.
     */
    public function test_dashboard_has_link_and_overzicht_allergenen_is_paginated_max_4(): void
    {
        $user = User::first() ?? User::factory()->create();

        $dashboard = $this->actingAs($user)->get('/dashboard');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Overzicht Allergenen');

        // Pagina 1 van /allergenen toont maximaal 4 records, A-Z op productnaam
        $response = $this->actingAs($user)->get('/allergenen?page=1');
        $response->assertStatus(200);
        $response->assertSee('Overzicht Allergenen');
        $response->assertSee('Naam Product');
        $response->assertSee('Naam Allergeen');
        $response->assertSee('Omschrijving');
        $response->assertSee('Aantal Aanwezig');
        $response->assertSee('Drop ninja’s');
        $response->assertSee('Honingdrop');
        $response->assertSee('Kruis Drop');
        $response->assertDontSee('Zoute Ruitjes');
    }

    /**
     * User Story 01 - Scenario 01:
     * Selecteer Lactose in de keuzelijst en klik op Maak selectie.
     * Alleen producten met Lactose (Honingdrop, Kruis Drop, Zoute Ruitjes) worden getoond.
     */
    public function test_scenario_01_filter_op_allergeen_lactose(): void
    {
        $user = User::first() ?? User::factory()->create();

        // Allergeen Id 4 = Lactose
        $response = $this->actingAs($user)->get('/allergenen?allergeen_id=4');
        $response->assertStatus(200);
        $response->assertSee('Honingdrop');
        $response->assertSee('Kruis Drop');
        $response->assertSee('Zoute Ruitjes');
        $response->assertDontSee('Mintnopjes');
        $response->assertDontSee('Turtles');
    }

    /**
     * User Story 01 - Scenario 02:
     * Klik op het vraagteken link in de kolom info van Kruis Drop (Product Id 12).
     * Toont Overzicht Leverancier gegevens van De Bron inclusief adresgegevens (Wireframe-03).
     */
    public function test_scenario_02_leverancier_gegevens_kruis_drop(): void
    {
        $user = User::first() ?? User::factory()->create();

        $response = $this->actingAs($user)->get('/allergenen/product/12/leverancier');
        $response->assertStatus(200);
        $response->assertSee('Overzicht Leverancier gegevens');
        $response->assertSee('De Bron');
        $response->assertSee('Remco Veenstra');
        $response->assertSee('06-34291234');
        $response->assertSee('Lunteren');
        $response->assertSee('Leon van Bonstraat');
        $response->assertSee('213');
    }

    /**
     * User Story 01 - Scenario 03:
     * Selecteer Soja (Id 5) en klik op het vraagteken van Drop ninja's (Product Id 14).
     * Toont Hom Ken Food en de melding "Er zijn geen adresgegevens bekent" (Wireframe-04).
     */
    public function test_scenario_03_filter_soja_en_leverancier_zonder_adresgegevens(): void
    {
        $user = User::first() ?? User::factory()->create();

        // Filter Soja (Id 5)
        $filterResponse = $this->actingAs($user)->get('/allergenen?allergeen_id=5');
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Drop ninja’s');
        $filterResponse->assertSee('Turtles');
        $filterResponse->assertSee('Zoute Rijen');
        $filterResponse->assertSee('Zoute Ruitjes');

        // Klik op ? bij Drop ninja's (Product Id 14)
        $infoResponse = $this->actingAs($user)->get('/allergenen/product/14/leverancier');
        $infoResponse->assertStatus(200);
        $infoResponse->assertSee('Overzicht Leverancier gegevens');
        $infoResponse->assertSee('Hom Ken Food');
        $infoResponse->assertSee('Hom Ken');
        $infoResponse->assertSee('06-23458477');
        $infoResponse->assertSee('Er zijn geen adresgegevens bekent');
    }

    /**
     * Validatietest: ongeldige allergeen_id parameter en niet-bestaand productId.
     */
    public function test_validation_and_not_found_handling(): void
    {
        $user = User::first() ?? User::factory()->create();

        $invalidFilter = $this->actingAs($user)->from('/allergenen')->get('/allergenen?allergeen_id=abc');
        $invalidFilter->assertSessionHasErrors('allergeen_id');

        $notFound = $this->actingAs($user)->get('/allergenen/product/99999/leverancier');
        $notFound->assertStatus(404);
    }
}
