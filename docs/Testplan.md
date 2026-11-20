# Testplan - BE-opdracht 03: Wijzigen Leverancier

**Opleiding:** Software Developer (IO-SD-2509AB)  
**Vak:** Back-End Leerjaar 2 (BE-LJ2)  
**Opdracht:** BE-opdracht 03  
**Auteur:** Student  
**Datum:** 20 november 2026

---

## 1. Doel van het Testplan
Het doel van dit testplan is om systematisch te verifiëren dat User Story 01 (*Wijzigen leverancier*) correct functioneert conform de acceptatiecriteria en wireframes van BE-opdracht 03.

---

## 2. Te testen onderdelen en scenario's

| Test Case | Scenario / Functionaliteit | Beschrijving | Verwacht Resultaat |
| :--- | :--- | :--- | :--- |
| **TC-01** | Wireframe-01 (Homepage) | Ingelogde gebruiker ziet de link "Wijzigen Leveranciers". | Link is zichtbaar en klikbaar op de Manager homepage / dashboard. |
| **TC-02** | Wireframe-02 (Paginering) | Overzicht leveranciers met server-side pagination max 4 records. | Pagina 1 toont 4 leveranciers; pagina 2 toont 2 leveranciers. Paginatieknoppen functioneren correct. |
| **TC-03** | Wireframe-03 (Details) | Klik op pen-icoon bij Astra Sweets. | Scherm *Leverancier Details* toont alle 8 velden (incl. adres: Den Dolderpad 2, 1067RC Utrecht). Knoppen [Wijzig], [terug], [home] aanwezig. |
| **TC-04** | Scenario 01 (Succesvol) | Klik op [Wijzig] bij Astra Sweets; wijzig Mobiel naar `06-39398825` en Straatnaam naar `Den Dolderlaan`; klik op [Sla Op]. | Melding *"De wijzigingen zijn doorgevoerd"*; na 3 seconden automatische redirect naar *Leverancier Details*; gegevens zijn in de database gewijzigd. |
| **TC-05** | Scenario 02 (Storing / Duplicaat) | Klik op [Wijzig] bij De Bron; wijzig Mobiel naar `06-39398825` (al in gebruik door Astra Sweets); klik op [Sla Op]. | Melding *"Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens"*; na 3 seconden automatische redirect naar *Leverancier Details*; gegevens worden niet gewijzigd. |
| **TC-06** | Unit Test: Paginering Limit | Uitvoeren van `test_get_leveranciers_paginated_respects_limit()`. | Methode retourneert maximaal 4 objecten met juiste eigenschappen. Test slaagt groen. |
| **TC-07** | Unit Test: Totaaltelling | Uitvoeren van `test_get_leveranciers_count_returns_positive_integer()`. | Methode retourneert het juiste aantal leveranciers (minimaal 6). Test slaagt groen. |
