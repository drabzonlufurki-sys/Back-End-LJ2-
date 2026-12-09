<?php

namespace Tests\Unit;

use App\Models\Allergeen;
use Tests\TestCase;

class AllergeenModelUnitTest extends TestCase
{
    /**
     * Unit Test 01: Test dat getAllAllergenen() alle actieve allergenen gesorteerd op naam (A-Z) retourneert.
     */
    public function test_get_all_allergenen_returns_sorted_active_list(): void
    {
        $allergenen = Allergeen::getAllAllergenen();

        $this->assertIsArray($allergenen);
        $this->assertCount(5, $allergenen);
        $this->assertEquals('AZO-Kleurstof', $allergenen[0]->Naam);
        $this->assertEquals('Soja', $allergenen[4]->Naam);
    }

    /**
     * Unit Test 02: Test dat getProductenMetAllergenen() max 4 records retourneert en getProductenMetAllergenenCount() het totaal telt.
     */
    public function test_get_producten_met_allergenen_respects_pagination_limit_and_count(): void
    {
        $total = Allergeen::getProductenMetAllergenenCount(null);
        $records = Allergeen::getProductenMetAllergenen(null, 4, 0);

        $this->assertIsInt($total);
        $this->assertGreaterThanOrEqual(13, $total);
        $this->assertIsArray($records);
        $this->assertCount(4, $records);
        $this->assertObjectHasProperty('ProductNaam', $records[0]);
        $this->assertObjectHasProperty('AllergeenNaam', $records[0]);
        $this->assertObjectHasProperty('AantalAanwezig', $records[0]);
    }
}
