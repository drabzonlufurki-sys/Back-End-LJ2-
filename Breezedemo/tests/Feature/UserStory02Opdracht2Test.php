<?php

namespace Tests\Feature;

use App\Models\Magazijn;
use App\Models\ProductPerLeverancier;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase;

class UserStory02Opdracht2Test extends TestCase
{
    /**
     * User Story 02 - Scenario 01:
     * Inzien detailscherm Levering product (Wireframe-04).
     */
    public function test_user_story_02_scenario_01_can_view_delivery_form(): void
    {
        $user = User::first() ?? User::factory()->create();
        $response = $this->actingAs($user)->get('/leverancier/1/product/1/levering');

        $response->assertStatus(200);
        $response->assertSee('Levering product');
        // Leveranciergegevens
        $response->assertSee('Venco');
        $response->assertSee('Bert van Linge');
        $response->assertSee('06-28493827');
        // Product
        $response->assertSee('Mintnopjes');
        // Invoervelden & knop
        $response->assertSee('Aantal producteenheden');
        $response->assertSee('Datum eerstvolgende levering');
        $response->assertSee('Sla op');
    }

    /**
     * User Story 02 - Scenario 01:
     * Nieuwe zending van product Mintnopjes van leverancier Venco toevoegen (25 eenheden).
     * Magazijn voorraad en Laatste levering worden gewijzigd.
     */
    public function test_user_story_02_scenario_01_add_delivery_updates_stock_and_date(): void
    {
        $user = User::first() ?? User::factory()->create();

        // Vooraf: controleer actuele magazijnvoorraad voor Mintnopjes
        $magazijnBefore = Magazijn::getByProductId(1);
        $stockBefore = (int) $magazijnBefore->AantalAanwezig;

        // POST nieuwe levering met aantal 25 en datum 2024-05-29 (29 mei 2024)
        $response = $this->actingAs($user)->post('/leverancier/1/product/1/levering', [
            'aantal' => 25,
            'datum_eerstvolgende_levering' => '2024-05-29',
        ]);

        // Moet redirecten naar Geleverde producten van Venco
        $response->assertRedirect('/leverancier/1/producten');

        // Controleer dat voorraad in Magazijn met 25 is verhoogd
        $magazijnAfter = Magazijn::getByProductId(1);
        $this->assertEquals($stockBefore + 25, (int) $magazijnAfter->AantalAanwezig);

        // Volg redirect en controleer weergave op het Geleverde producten detailscherm (Wireframe-02)
        $followResponse = $this->actingAs($user)->get('/leverancier/1/producten');
        $followResponse->assertStatus(200);
        $followResponse->assertSee((string) ($stockBefore + 25));

        // Controleer dat vandaag als laatste leveringdatum zichtbaar is
        $todayFormatted = date('d-m-Y');
        $followResponse->assertSee($todayFormatted);
    }

    /**
     * User Story 02 - Scenario 02:
     * Toevoegen zending van Winegums van leverancier Basset is niet succesvol
     * omdat Winegums niet meer wordt gemaakt (IsActief is false).
     * Toont melding en 4 seconden redirect.
     */
    public function test_user_story_02_scenario_02_winegums_inactive_error_and_redirect(): void
    {
        $user = User::first() ?? User::factory()->create();

        // POST zending met aantal 30 en datum van vandaag
        $response = $this->actingAs($user)->post('/leverancier/4/product/10/levering', [
            'aantal' => 30,
            'datum_eerstvolgende_levering' => date('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $response->assertSee('Levering product');

        // Exacte melding conform Scenario 02
        $response->assertSee('Het product Winegums van de leverancier Basset wordt niet meer geproduceerd');

        // 4 seconden refresh meta tag naar Geleverde producten
        $response->assertSee('content="4;url=http://localhost:8000/leverancier/4/producten"', false);

        // Controleer dat er GEEN levering is toegevoegd voor Winegums met aantal 30
        $magazijnWinegums = Magazijn::getByProductId(10);
        $this->assertNull($magazijnWinegums->AantalAanwezig, 'Voorraad van Winegums moet NULL blijven.');
    }
}
