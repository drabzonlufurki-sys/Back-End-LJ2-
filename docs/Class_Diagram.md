# Class Diagram - BE-opdracht 03: Wijzigen Leverancier

**Opleiding:** Software Developer (IO-SD-2509AB)  
**Opdracht:** BE-opdracht 03 (Jamin Magazijnbeheer)  
**Architectuur:** MVC-Framework (Laravel) met PDO en Stored Procedures

---

## Mermaid UML Class Diagram

```mermaid
classDiagram
    direction TB

    class Route {
        +GET /leveranciers/wijzigen
        +GET /leverancier/{id}/details
        +GET /leverancier/{id}/edit
        +POST /leverancier/{id}/update
    }

    class LeverancierController {
        +overzichtWijzigen(Request request): View
        +details(int id): View
        +edit(int id): View
        +update(Request request, int id): View
        +index(): View
        +producten(int leverancierId): View
    }

    class Leverancier {
        +int Id
        +string Naam
        +string ContactPersoon
        +string LeverancierNummer
        +string Mobiel
        +int ContactId
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +getLeveranciersPaginated(int limit, int offset): array
        +getLeveranciersCount(): int
        +getLeverancierDetailsById(int id): object
        +updateLeverancierEnContact(int id, string naam, string contactpersoon, string leveranciernummer, string mobiel, string straat, string huisnummer, string postcode, string stad): bool
        +getLeveranciersOverzicht(): array
        +getLeverancierById(int id): object
        +contact(): BelongsTo
    }

    class Contact {
        +int Id
        +string Straat
        +string Huisnummer
        +string Postcode
        +string Stad
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +leverancier(): HasOne
    }

    class StoredProcedures {
        <<MySQL Database>>
        +sp_GetLeveranciersOverzichtPagination(p_limit, p_offset)
        +sp_GetLeveranciersCount()
        +sp_GetLeverancierDetailsById(p_id)
        +sp_UpdateLeverancierEnContact(p_id, p_naam, p_contactpersoon, p_leveranciernummer, p_mobiel, p_straat, p_huisnummer, p_postcode, p_stad)
    }

    class BladeViews {
        <<Presentation Layer>>
        +Wireframe_01_Dashboard
        +Wireframe_02_OverzichtWijzigen
        +Wireframe_03_LeverancierDetails
        +Wireframe_04_WijzigFormulier
    }

    Route --> LeverancierController : aanroepen via HTTP
    LeverancierController --> Leverancier : data opvragen & bijwerken
    LeverancierController --> BladeViews : data doorsturen naar view
    Leverancier --> Contact : 1 op 1 relatie
    Leverancier ..> StoredProcedures : voert uit via PDO
```
