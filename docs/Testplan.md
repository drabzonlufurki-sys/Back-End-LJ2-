# Testplan - BE-opdracht 04: Overzicht Allergenen

**Opleiding:** Software Developer (IO-SD-2509AB)  
**Vak:** Back-End Leerjaar 2 (BE-LJ2)  
**Opdracht:** BE-opdracht 04  
**Auteur:** Student  
**Datum:** 9 december 2026

---

## 1. Doel van het Testplan
Het doel van dit testplan is om systematisch te verifiëren dat User Story 01 (*Overzicht Allergenen*) correct functioneert conform alle drie de scenario's, de 4 wireframes, de pagination-eis (maximaal 4 records) en de validatie/foutafhandeling van BE-opdracht 04.

---

## 2. Te testen onderdelen en scenario's

| Test Case | Scenario / Functionaliteit | Beschrijving | Verwacht Resultaat |
| :--- | :--- | :--- | :--- |
| **TC-01** | Wireframe-01 (Homepage) & Wireframe-02 (Sortering + Pagination) | Ingelogde manager klikt op de link "Overzicht Allergenen" op de homepage/dashboard. | Scherm *Overzicht Allergenen* opent met producten gesorteerd (A-Z) op productnaam en maximaal 4 records per pagina (server-side pagination). |
| **TC-02** | Scenario 01 (Filter op Lactose) | Selecteer in de keuzelijst het allergeen `Lactose` en klik op de knop `Maak selectie`. | Alleen producten die het allergeen `Lactose` bevatten (`Honingdrop`, `Kruis Drop`, `Zoute Ruitjes`) worden getoond. |
| **TC-03** | Scenario 02 (Leverancier met adresgegevens) | Selecteer `Lactose`, klik op `Maak selectie` en klik op het `?` icoon bij `Kruis Drop`. | Pagina *Overzicht Leverancier gegevens* toont: `De Bron`, `Remco Veenstra`, `06-34291234`, `Lunteren`, `Leon van Bonstraat`, `213`. |
| **TC-04** | Scenario 03 (Leverancier zonder adresgegevens) | Selecteer `Soja`, klik op `Maak selectie` en klik op het `?` icoon bij `Drop ninja’s`. | Pagina *Overzicht Leverancier gegevens* toont: `Hom Ken Food`, `Hom Ken`, `06-23458477` en de mededeling `Er zijn geen adresgegevens bekent`. |
| **TC-05** | Validatie & Foutafhandeling | Voer een ongeldige filterparameter (`allergeen_id=abc`) of niet-bestaand productId (`99999`) in. | Validatiefout bij ongeldig `allergeen_id`; 404 foutpagina bij niet-bestaand product. |
| **TC-06** | Unit Test 01 (`Allergeen::getAllAllergenen`) | Roep `Allergeen::getAllAllergenen()` aan. | Retourneert 5 actieve allergenen gesorteerd op `Naam` (A-Z). Test slaagt groen. |
| **TC-07** | Unit Test 02 (`Allergeen::getProductenMetAllergenen` & `Count`) | Roep `getProductenMetAllergenen(null, 4, 0)` en `getProductenMetAllergenenCount(null)` aan. | Retourneert maximaal 4 records met verwachte velden en een totaal van minimaal 13 records. Test slaagt groen. |
