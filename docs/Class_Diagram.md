# Class Diagram - BE-opdracht 04: Overzicht Allergenen

**Opleiding:** Software Developer (IO-SD-2509AB)  
**Opdracht:** BE-opdracht 04 (Jamin Magazijnbeheer)  
**Architectuur:** MVC-Framework (Laravel) met PDO en Stored Procedures

---

## Mermaid UML Class Diagram

```mermaid
classDiagram
    direction TB

    class Route {
        +GET /allergenen
        +GET /allergenen/product/{productId}/leverancier
        +GET /magazijn/allergenen/{productId}
    }

    class AllergeenController {
        +overzicht(Request request): View
        +leverancierInfo(int productId): View
        +show(int productId): View
    }

    class Allergeen {
        +int Id
        +string Naam
        +string Omschrijving
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +getAllAllergenen(): array
        +getProductenMetAllergenen(int? allergeenId, int limit, int offset): array
        +getProductenMetAllergenenCount(int? allergeenId): int
        +getAllergenenByProductId(int productId): array
    }

    class Product {
        +int Id
        +string Naam
        +string Barcode
        +bool IsActief
        +string Opmerking
        +DateTime DatumAangemaakt
        +DateTime DatumGewijzigd
        +getProductById(int id): object
        +isProductActief(int id): bool
        +allergenen(): BelongsToMany
    }

    class Leverancier {
        +int Id
        +string Naam
        +string ContactPersoon
        +string LeverancierNummer
        +string Mobiel
        +int? ContactId
        +bool IsActief
        +getLeverancierGegevensByProductId(int productId): object
        +contact(): BelongsTo
    }

    class Contact {
        +int Id
        +string Straat
        +string Huisnummer
        +string Postcode
        +string Stad
        +bool IsActief
        +leverancier(): HasOne
    }

    class StoredProcedures {
        <<MySQL Database>>
        +sp_GetAllAllergenen()
        +sp_GetProductenMetAllergenen(p_allergeenId, p_limit, p_offset)
        +sp_GetProductenMetAllergenenCount(p_allergeenId)
        +sp_GetLeverancierGegevensByProductId(p_productId)
    }

    class BladeViews {
        <<Presentation Layer>>
        +Wireframe_01_Dashboard_Homepage
        +Wireframe_02_OverzichtAllergenen
        +Wireframe_03_OverzichtLeverancierGegevens
        +Wireframe_04_LeverancierZonderAdresgegevens
    }

    Route --> AllergeenController : aanroepen via HTTP
    AllergeenController --> Allergeen : allergenen & gefilterde producten
    AllergeenController --> Product : productcontrole via Id
    AllergeenController --> Leverancier : leveranciergegevens ophalen
    AllergeenController --> BladeViews : data doorsturen naar view
    Leverancier --> Contact : 0..1 relatie (nullable ContactId)
    Product --> Allergeen : n:m via ProductPerAllergeen
    Allergeen ..> StoredProcedures : voert uit via PDO
    Leverancier ..> StoredProcedures : voert uit via PDO
```
