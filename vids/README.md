# Video Demonstraties Jamin Magazijn Applicatie

Plaats in deze map je schermopname van BE-opdracht 02 (bijvoorbeeld `demonstratie_opdracht_02.mp4`):
- Opgenomen met `Win` + `Shift` + `S` of Xbox Game Bar (`Win` + `G`)
- Duur: maximaal 60 seconden
- Geen code filmen, alleen de handelingen in de browser en PhpMyAdmin:

## Te tonen handelingen in het filmpje (max 60 sec):
1. **Createscript & Tabellen (PhpMyAdmin / Database)**:
   - Laat kort de 6 tabellen zien (`Leverancier`, `Product`, `Magazijn`, `Allergeen`, `ProductPerAllergeen`, `ProductPerLeverancier`).
   - Laat zien dat de relaties (PK/FK), systeemvelden en initiële data (incl. Quality Street en inactief Winegums) zijn aangemaakt.
2. **User Story 01 - Scenario 01**:
   - Ga naar `Overzicht Leveranciers`.
   - Laat zien dat leveranciers zijn gesorteerd op het veld *Aantal verschillende producten* (aflopend: 3, 3, 3, 3, 1, 0).
   - Klik op het box-icoon 📦 bij leverancier **Venco**.
   - Het detailscherm `Geleverde producten` opent met de leveranciergegevens en producten gesorteerd op *Aantal in magazijn* aflopend (Mintnopjes 453, Schoolkrijt 400, Honingdrop 1).
3. **User Story 01 - Scenario 02**:
   - Ga terug naar `Overzicht Leveranciers`.
   - Klik op het box-icoon 📦 bij leverancier **Quality Street**.
   - Melding verschijnt: *“Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin”*.
   - Laat zien dat na 3 seconden automatisch het scherm `Overzicht leveranciers` weer wordt geladen.
4. **User Story 02 - Scenario 01**:
   - Ga naar leverancier **Venco** via het box-icoon.
   - Klik op het plus-icoon ➕ bij het product **Mintnopjes**.
   - Vul bij *Aantal producteenheden* het getal **25** in.
   - Vul bij *Datum eerstvolgende levering* de datum **29 mei 2024** in.
   - Klik op de knop **Sla op**.
   - Je komt terug op `Geleverde producten`: *Aantal in magazijn* is gewijzigd (verhoogd met 25) en *Laatste levering* is gewijzigd naar vandaag.
5. **User Story 02 - Scenario 02**:
   - Ga naar `Overzicht Leveranciers` en klik op het box-icoon bij leverancier **Basset**.
   - Klik op het plus-icoon ➕ bij het product **Winegums** (IsActief staat op false).
   - Vul aantal **30** in en de datum van vandaag.
   - Klik op **Sla op**.
   - Melding verschijnt: *“Het product Winegums van de leverancier Basset wordt niet meer geproduceerd”*.
   - Laat zien dat je na 4 seconden automatisch wordt doorgestuurd naar het overzicht `Geleverde producten` van Basset.
