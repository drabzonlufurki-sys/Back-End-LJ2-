# Video Demonstraties Jamin Magazijn Applicatie - Opdracht 04

Plaats in deze map je schermopname van BE-opdracht 04 (bijvoorbeeld `demonstratie_opdracht_04.mp4`):
- Opgenomen met `Win` + `Shift` + `S` of Xbox Game Bar (`Win` + `G`)
- Duur: maximaal 120 seconden
- Geen code filmen, alleen de handelingen in de browser en PhpMyAdmin.

## Te tonen handelingen in het filmpje (max 120 sec):

1. **Createscript & Tabellen (PhpMyAdmin / Database)**:
   - Laat kort de **7 tabellen** zien: `Contact`, `Leverancier`, `Product`, `Magazijn`, `Allergeen`, `ProductPerAllergeen`, `ProductPerLeverancier`.
   - Laat in `Leverancier` het nieuwe record **Hom Ken Food** (`ContactId = NULL`) zien en in `Product` het nieuwe record **Drop ninja’s**.
   - Laat kort zien dat de Stored Procedures (`sp_GetAllAllergenen`, `sp_GetProductenMetAllergenen`, `sp_GetProductenMetAllergenenCount`, `sp_GetLeverancierGegevensByProductId`) aanwezig zijn.

2. **User Story 01 - Wireframe-01 & Wireframe-02 (Overzicht Allergenen + Pagination)**:
   - Log in op de Jamin webapplicatie (`magazijn@jamin.nl` / `password`).
   - Klik op de link **Overzicht Allergenen** op de Manager homepage / dashboard.
   - Laat zien dat de producten met allergenen **gesorteerd zijn (A-Z) op naam product** en dat er **maximaal 4 records per pagina** getoond worden (klik eventueel even door pagina 1, 2).

3. **User Story 01 - Scenario 01 (Filter op Lactose)**:
   - Selecteer in de keuzelijst *Allergeen* de optie **Lactose**.
   - Klik op de knop **Maak selectie**.
   - Laat zien dat alleen de producten met het allergeen **Lactose** worden getoond (*Honingdrop*, *Kruis Drop*, *Zoute Ruitjes*).

4. **User Story 01 - Scenario 02 (Leveranciergegevens van Kruis Drop)**:
   - Klik op het **vraagteken (`?`)** in de kolom *info* bij het product **Kruis Drop**.
   - De pagina **Overzicht Leverancier gegevens** opent (Wireframe-03) met alle gegevens van **De Bron** (*Remco Veenstra*, *06-34291234*, *Lunteren*, *Leon van Bonstraat*, *213*).

5. **User Story 01 - Scenario 03 (Filter op Soja & Leverancier zonder adresgegevens)**:
   - Ga terug naar **Overzicht Allergenen**.
   - Selecteer in de keuzelijst *Allergeen* de optie **Soja** en klik op **Maak selectie**.
   - Alleen producten met het allergeen **Soja** verschijnen (*Drop ninja’s*, *Turtles*, *Zoute Rijen*, *Zoute Ruitjes*).
   - Klik op het **vraagteken (`?`)** in de kolom *info* bij **Drop ninja’s**.
   - De pagina **Overzicht Leverancier gegevens** opent (Wireframe-04) met **Hom Ken Food**, **Hom Ken**, **06-23458477** en de melding: **“Er zijn geen adresgegevens bekent”**.
