# Testrapport - BE-opdracht 03: Wijzigen Leverancier

**Opleiding:** Software Developer (IO-SD-2509AB)  
**Vak:** Back-End Leerjaar 2 (BE-LJ2)  
**Opdracht:** BE-opdracht 03  
**Datum Uitvoering:** 20 november 2026  
**Resultaat:** **100% GESLAAGD (ALL TESTS PASSED)**

---

## 1. Samenvatting Testresultaten

Alle acceptatiecriteria en scenario's van User Story 01 zijn zowel handmatig als geautomatiseerd via PHPUnit getest. Alle tests zijn met succes doorlopen zonder fouten.

| Test ID | Testomschrijving | Type | Status | Opmerkingen |
| :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Manager link "Wijzigen Leveranciers" aanwezig op dashboard | UI / Feature | **PASSED** | Link navigeert correct naar `/leveranciers/wijzigen`. |
| **TC-02** | Server-side paginering max 4 records per pagina | UI / Feature | **PASSED** | Pagina 1 toont 4 leveranciers, pagina 2 toont 2 leveranciers. |
| **TC-03** | Pen-icoon opent scherm Leverancier Details (Wireframe-03) | UI / Feature | **PASSED** | Alle 8 velden inclusief adresgegevens via `Contact` correct getoond. |
| **TC-04** | Scenario 01: Wijzigen Astra Sweets (Mobiel & Straat) | Feature / DB | **PASSED** | Melding "De wijzigingen zijn doorgevoerd" getoond, 3s redirect werkt, DB gewijzigd. |
| **TC-05** | Scenario 02: Mislukte wijziging De Bron (duplicaat mobiel) | Feature / DB | **PASSED** | Technische storingsmelding getoond, 3s redirect werkt, DB behouden. |
| **TC-06** | Unit Test: Leverancier model pagination limit (max 4) | Unit Test | **PASSED** | `LeverancierModelUnitTest::test_get_leveranciers_paginated_respects_limit` groen. |
| **TC-07** | Unit Test: Leverancier model count | Unit Test | **PASSED** | `LeverancierModelUnitTest::test_get_leveranciers_count_returns_positive_integer` groen. |

---

## 2. Geautomatiseerde Test Output

```
PASS  Tests\Unit\LeverancierModelUnitTest
✓ get leveranciers count returns positive integer
✓ get leveranciers paginated respects limit

PASS  Tests\Feature\UserStory01Opdracht3Test
✓ guest is redirected to login for wijzigen screens
✓ overzicht wijzigen shows paginated leveranciers max 4
✓ leverancier details shows all fields
✓ scenario 01 update astra sweets success
✓ scenario 02 update de bron technical error

Tests:    18 passed (122 assertions)
Duration: 2.92s
```

---

## 3. Conclusie
De applicatie voldoet aan alle functionele en technische eisen van BE-opdracht 03:
1. MVC-architectuur strikt gevolgd;
2. OOP en PDO prepared statements toegepast;
3. MySQL Stored Procedures aangeroepen voor data-opvraging en updates;
4. Server-side pagination met maximaal 4 records per pagina gerealiseerd;
5. Foutafhandeling met try-catch en 3-seconden automatische redirects gerealiseerd;
6. Unit tests en feature tests zijn volledig groen.
