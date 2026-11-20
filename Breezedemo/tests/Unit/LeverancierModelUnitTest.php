<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Leverancier;

class LeverancierModelUnitTest extends TestCase
{
    /**
     * Unit Test 01: Test dat de methode getLeveranciersCount() een integer getal groter dan 0 retourneert.
     */
    public function test_get_leveranciers_count_returns_positive_integer(): void
    {
        $count = Leverancier::getLeveranciersCount();

        $this->assertIsInt($count);
        $this->assertGreaterThanOrEqual(6, $count, 'Er moeten minimaal 6 leveranciers in de database staan.');
    }

    /**
     * Unit Test 02: Test dat getLeveranciersPaginated() exact het opgegeven aantal records (max 4 per pagina) retourneert.
     */
    public function test_get_leveranciers_paginated_respects_limit(): void
    {
        $limit = 4;
        $offset = 0;
        $records = Leverancier::getLeveranciersPaginated($limit, $offset);

        $this->assertIsArray($records);
        $this->assertLessThanOrEqual(4, count($records), 'Maximaal 4 records per pagina conform Opdracht 03 pagination specificatie.');
        $this->assertNotEmpty($records);
        $this->assertObjectHasProperty('Naam', $records[0]);
        $this->assertObjectHasProperty('ContactPersoon', $records[0]);
    }
}
