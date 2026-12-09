# Testrapport - BE-opdracht 04: Overzicht Allergenen

**Opleiding:** Software Developer (IO-SD-2509AB)  
**Vak:** Back-End Leerjaar 2 (BE-LJ2)  
**Opdracht:** BE-opdracht 04  
**Datum Uitvoering:** 9 december 2026  
**Resultaat:** **100% GESLAAGD (ALL TESTS PASSED)**

---

## 1. Samenvatting Testresultaten

Alle acceptatiecriteria en de 3 scenario's van User Story 01 (*Overzicht Allergenen*) zijn geautomatiseerd via PHPUnit (Unit- en Feature-tests) én functioneel getest. Alle tests zijn met succes doorlopen.

| Test ID | Testomschrijving | Type | Status | Opmerkingen |
| :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Homepage link + Overzicht Allergenen A-Z & server-side pagination max 4 | UI / Feature | **PASSED** | Maximaal 4 records op pagina 1, gesorteerd van A naar Z. |
| **TC-02** | Scenario 01: Filteren op allergeen `Lactose` via `Maak selectie` | UI / Feature | **PASSED** | Alleen `Honingdrop`, `Kruis Drop` en `Zoute Ruitjes` zichtbaar. |
| **TC-03** | Scenario 02: Klik op `?` bij `Kruis Drop` toont gegevens van `De Bron` | Feature / DB | **PASSED** | Alle 6 velden incl. `Lunteren`, `Leon van Bonstraat`, `213` getoond. |
| **TC-04** | Scenario 03: Filter `Soja` + klik op `?` bij `Drop ninja’s` toont `Hom Ken Food` | Feature / DB | **PASSED** | Mededeling `Er zijn geen adresgegevens bekent` wordt getoond (Wireframe-04). |
| **TC-05** | Validatie & 404 foutafhandeling | Feature | **PASSED** | Ongeldige query parameter geeft validatiefout; ongeldig product geeft 404. |
| **TC-06** | Unit Test: `Allergeen::getAllAllergenen()` | Unit Test | **PASSED** | `AllergeenModelUnitTest::test_get_all_allergenen_returns_sorted_active_list` groen. |
| **TC-07** | Unit Test: `Allergeen::getProductenMetAllergenen()` & `Count` | Unit Test | **PASSED** | `AllergeenModelUnitTest::test_get_producten_met_allergenen_respects_pagination_limit_and_count` groen. |

---

## 2. Geautomatiseerde Test Output

```
PASS  Tests\Unit\AllergeenModelUnitTest
✓ get all allergenen returns sorted active list
✓ get producten met allergenen respects pagination limit and count

PASS  Tests\Feature\UserStory01Opdracht4Test
✓ guest is redirected to login for allergenen overzicht
✓ dashboard has link and overzicht allergenen is paginated max 4
✓ scenario 01 filter op allergeen lactose
✓ scenario 02 leverancier gegevens kruis drop
✓ scenario 03 filter soja en leverancier zonder adresgegevens
✓ validation and not found handling

Tests:    28 passed (198 assertions)
Duration: 2.95s
```

---

## 3. Conclusie
De applicatie voldoet aan alle functionele en technische eisen van BE-opdracht 04:
1. MVC-architectuur (Laravel), OOP en PDO prepared statements gebruikt;
2. MySQL Stored Procedures (`sp_GetAllAllergenen`, `sp_GetProductenMetAllergenen`, `sp_GetProductenMetAllergenenCount`, `sp_GetLeverancierGegevensByProductId`) aangeroepen vanuit de Models;
3. Alle 7 tabellen met systeemvelden (`IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`) en nieuwe testdata (`Hom Ken Food` + `Drop ninja’s`) aangemaakt;
4. Server-side pagination met maximaal 4 records per pagina toegepast;
5. Unit tests en feature tests zijn volledig groen.
