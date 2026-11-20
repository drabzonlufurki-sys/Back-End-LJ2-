# Video Demonstraties Jamin Magazijn Applicatie - Opdracht 03

Plaats in deze map je schermopname van BE-opdracht 03 (bijvoorbeeld `demonstratie_opdracht_03.mp4`):
- Opgenomen met `Win` + `Shift` + `S` of Xbox Game Bar (`Win` + `G`)
- Duur: maximaal 60 seconden
- Geen code filmen, alleen de handelingen in de browser en PhpMyAdmin.

## Te tonen handelingen in het filmpje (max 60 sec):

1. **Createscript & Tabellen (PhpMyAdmin / Database)**:
   - Laat kort de **7 tabellen** zien: `Contact`, `Leverancier`, `Product`, `Magazijn`, `Allergeen`, `ProductPerAllergeen`, `ProductPerLeverancier`.
   - Laat zien dat de tabel `Contact` bestaat en dat `Leverancier` de foreign key `ContactId` heeft.
   - Laat kort zien dat de Stored Procedures (`sp_GetLeveranciersOverzichtPagination`, `sp_GetLeverancierDetailsById`, `sp_UpdateLeverancierEnContact`) aanwezig zijn.

2. **User Story 01 - Wireframe-01 & Wireframe-02**:
   - Log in op de Jamin webapplicatie (`magazijn@jamin.nl` / `password`).
   - Klik op de link **Wijzigen Leveranciers** op de Manager homepage / dashboard.
   - Je komt op het scherm **Overzicht leveranciers**.
   - Laat zien dat er **server-side paginering** is toegepast met **maximaal 4 records per pagina**:
     - Pagina 1 toont 4 leveranciers (Venco, Astra Sweets, Haribo, Basset).
     - Klik op pagina 2: toont de overige 2 leveranciers (De Bron, Quality Street).
     - Ga terug naar pagina 1.

3. **User Story 01 - Scenario 01**:
   - Klik op het **pen-icoon (🖊️)** in de kolom *Leverancier Details* bij **Astra Sweets**.
   - De pagina **Leverancier Details** opent (Wireframe-03) met alle 8 velden (incl. Den Dolderpad 2, Utrecht).
   - Klik op de knop **Wijzig**.
   - De pagina **Wijzig Leveranciergegevens** (Wireframe-04) opent.
   - Verander het veld **Mobiel** in: `06-39398825`.
   - Verander het veld **Straatnaam** in: `Den Dolderlaan`.
   - Klik op de knop **Sla Op**.
   - De melding verschijnt: *“De wijzigingen zijn doorgevoerd”*.
   - Laat zien dat je na **3 seconden** automatisch wordt doorgestuurd naar de pagina *Leverancier Details* van Astra Sweets met de bijgewerkte gegevens.

4. **User Story 01 - Scenario 02**:
   - Ga terug naar het overzicht (via de knop *terug* of navigeer naar pagina 2).
   - Klik op het **pen-icoon (🖊️)** bij leverancier **De Bron**.
   - Klik op de knop **Wijzig**.
   - Verander het veld **Mobiel** in: `06-39398825` (het nummer dat zojuist aan Astra Sweets is toegekend).
   - Klik op de knop **Sla Op**.
   - De foutmelding verschijnt: *“Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens”*.
   - Laat zien dat je na **3 seconden** automatisch wordt doorgestuurd naar de pagina *Leverancier Details* van De Bron.
