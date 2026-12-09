# Database Specificatie Tabel - Magazijn Jamin

**Opleiding:** Software Developer (IO-SD-2509AB)  
**Vak:** Back-End Leerjaar 2 (BE-LJ2)  
**Opdracht:** BE-opdracht 04  
**Bedrijf:** Jamin  
**Database Managementsysteem:** MySQL / MariaDB (InnoDB)

---

## Inhoudsopgave
1. [Overzicht Tabellen & Relaties (ERD concept)](#1-overzicht-tabellen--relaties)
2. [Systeemvelden](#2-systeemvelden)
3. [Tabel: Contact](#3-tabel-contact)
4. [Tabel: Leverancier](#4-tabel-leverancier)
5. [Tabel: Product](#5-tabel-product)
6. [Tabel: Magazijn](#6-tabel-magazijn)
7. [Tabel: Allergeen](#7-tabel-allergeen)
8. [Tabel: ProductPerAllergeen](#8-tabel-productperallergeen)
9. [Tabel: ProductPerLeverancier](#9-tabel-productperleverancier)
10. [Stored Procedures](#10-stored-procedures)

---

## 1. Overzicht Tabellen & Relaties

Het databasesysteem voor Jamin bestaat voor BE-opdracht 04 uit **zeven specificatietabellen**:
- **Contact**: Bevat de adres- en woonplaatsgegevens van de contactpersonen van leveranciers.
- **Leverancier**: Bevat de bedrijfsgegevens van de leveranciers (incl. nieuw record `Hom Ken Food` met `ContactId = NULL`).
- **Product**: Bevat de productgegevens en unieke barcodes (incl. nieuw record `Drop ninja’s`).
- **Magazijn**: Bevat de voorraadadministratie (verpakkingseenheid en aantal aanwezig per product).
- **Allergeen**: Bevat de allergenen en bijbehorende omschrijvingen (`Gluten`, `Gelatine`, `AZO-Kleurstof`, `Lactose`, `Soja`).
- **ProductPerAllergeen**: Koppeltabel (n:m relatie) tussen Product en Allergeen (incl. `Drop ninja’s` met `Soja`).
- **ProductPerLeverancier**: Koppeltabel en leveringsgeschiedenis (n:m relatie met attributen) tussen Leverancier en Product.

### Relaties:
- `Contact (0..1)` -> `(n) Leverancier` (via `Leverancier.ContactId`, nullable)
- `Product (1)` -> `(0..1) Magazijn` (via `Magazijn.ProductId`)
- `Product (1)` -> `(n) ProductPerAllergeen` (via `ProductPerAllergeen.ProductId`)
- `Allergeen (1)` -> `(n) ProductPerAllergeen` (via `ProductPerAllergeen.AllergeenId`)
- `Leverancier (1)` -> `(n) ProductPerLeverancier` (via `ProductPerLeverancier.LeverancierId`)
- `Product (1)` -> `(n) ProductPerLeverancier` (via `ProductPerLeverancier.ProductId`)

---

## 2. Systeemvelden

Conform de specificaties van BE-opdracht 04 bevat **elke tabel** in de database de volgende vier verplichte systeemvelden:

| Veldnaam | Datatype | Lengte/Formaat | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **IsActief** | BIT | 1 | Nee | `b'1'` (1) | Geeft aan of het record actief is (1) of inactief (0). |
| **Opmerking** | VARCHAR | 250 | Ja | `NULL` | Administratieve notitie bij het record. |
| **DatumAangemaakt** | DATETIME | 6 (microseconden) | Nee | `CURRENT_TIMESTAMP(6)` | Tijdstip waarop het record voor het eerst is ingevoerd. |
| **DatumGewijzigd** | DATETIME | 6 (microseconden) | Nee | `CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)` | Tijdstip waarop het record het laatst gewijzigd is. |

---

## 3. Tabel: Contact

Deze tabel registreert de adresgegevens van leveranciers.

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van het contactadres. |
| **Straat** | VARCHAR | 50 | - | Nee | - | Straatnaam van de vestiging. |
| **Huisnummer** | VARCHAR | 10 | - | Nee | - | Huisnummer inclusief eventuele toevoeging. |
| **Postcode** | VARCHAR | 10 | - | Nee | - | Postcode (bijv. 1067RC). |
| **Stad** | VARCHAR | 50 | - | Nee | - | Vestigingsplaats / stad. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld. |
| **Opmerking** | VARCHAR | 250 | - | Ja | `NULL` | Systeemveld. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |

---

## 4. Tabel: Leverancier

Deze tabel registreert alle leveranciers (incl. `Hom Ken Food` zonder gekoppeld contactadres).

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van de leverancier. |
| **Naam** | VARCHAR | 50 | - | Nee | - | Bedrijfsnaam (bijv. De Bron, Hom Ken Food). |
| **ContactPersoon** | VARCHAR | 50 | - | Nee | - | Naam contactpersoon. |
| **LeverancierNummer**| VARCHAR | 20 | UNIQUE | Nee | - | Uniek zakelijk leveranciernummer. |
| **Mobiel** | VARCHAR | 15 | UNIQUE | Nee | - | Telefoonnummer leverancier. |
| **ContactId** | INT UNSIGNED | - | FK | **Ja** | `NULL` | Verwijzing naar `Contact(Id)` (`NULL` bij Hom Ken Food). |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld. |
| **Opmerking** | VARCHAR | 250 | - | Ja | `NULL` | Systeemveld. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |

---

## 5. Tabel: Product

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van het product. |
| **Naam** | VARCHAR | 50 | - | Nee | - | Naam van het product (incl. nieuw record `Drop ninja’s`). |
| **Barcode** | VARCHAR | 13 | UNIQUE | Nee | - | 13-cijferige unieke EAN-barcode. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Actieve status (0 voor Winegums). |
| **Opmerking** | VARCHAR | 250 | - | Ja | `NULL` | Systeemveld. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |

---

## 6. Tabel: Magazijn

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek ID magazijnregel. |
| **ProductId** | INT UNSIGNED | - | FK | Nee | - | Verwijzing naar `Product(Id)`. |
| **VerpakkingsEenheid**| DECIMAL | (4,1) | - | Nee | - | Gewicht per eenheid in kg. |
| **AantalAanwezig** | INT | - | - | Ja | `NULL` | Voorraadaantal. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld. |
| **Opmerking** | VARCHAR | 250 | - | Ja | `NULL` | Systeemveld. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |

---

## 7. Tabel: Allergeen

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van allergeen. |
| **Naam** | VARCHAR | 50 | - | Nee | - | Naam allergeen (bijv. Lactose, Soja). |
| **Omschrijving** | VARCHAR | 255 | - | Nee | - | Omschrijving allergeen. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld. |
| **Opmerking** | VARCHAR | 250 | - | Ja | `NULL` | Systeemveld. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |

---

## 8. Tabel: ProductPerAllergeen

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek ID koppeling. |
| **ProductId** | INT UNSIGNED | - | FK | Nee | - | Verwijzing naar `Product(Id)`. |
| **AllergeenId** | INT UNSIGNED | - | FK | Nee | - | Verwijzing naar `Allergeen(Id)`. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld. |
| **Opmerking** | VARCHAR | 250 | - | Ja | `NULL` | Systeemveld. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |

---

## 9. Tabel: ProductPerLeverancier

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek ID levering. |
| **LeverancierId** | INT UNSIGNED | - | FK | Nee | - | Verwijzing naar `Leverancier(Id)`. |
| **ProductId** | INT UNSIGNED | - | FK | Nee | - | Verwijzing naar `Product(Id)`. |
| **DatumLevering** | DATE | - | - | Nee | - | Datum van levering. |
| **Aantal** | INT | - | - | Nee | - | Aantal geleverde stuks. |
| **DatumEerstVolgendeLevering**| DATE | - | - | Ja | `NULL` | Verwachte volgende leverdatum. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld. |
| **Opmerking** | VARCHAR | 250 | - | Ja | `NULL` | Systeemveld. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |

---

## 10. Stored Procedures

| Naam | Parameters | Omschrijving |
| :--- | :--- | :--- |
| **`sp_GetAllAllergenen`** | Geen | Haalt alle actieve allergenen op (A-Z) voor de keuzelijst op Overzicht Allergenen. |
| **`sp_GetProductenMetAllergenen`** | `p_allergeenId INT, p_limit INT, p_offset INT` | Haalt producten met allergenen op (A-Z op productnaam), optioneel gefilterd op allergeen en voorzien van server-side pagination (max 4). |
| **`sp_GetProductenMetAllergenenCount`** | `p_allergeenId INT` | Retourneert het totaal aantal product-allergeen records voor paginering. |
| **`sp_GetLeverancierGegevensByProductId`** | `p_productId INT` | Haalt leverancier- en optionele contactgegevens (`LEFT JOIN Contact`) op bij een product met allergeen. |
| **`sp_GetLeveranciersOverzicht`** | Geen | Haalt leveranciers op gesorteerd op diversiteit van geleverde producten aflopend. |
| **`sp_GetLeverancierById`** | `p_id INT` | Haalt basisgegevens van 1 leverancier op. |
| **`sp_GetGeleverdeProductenByLeverancier`** | `p_leverancierId INT` | Haalt geleverde producten op gesorteerd op magazijnvoorraad aflopend. |
| **`sp_AddProductLevering`** | `p_leverancierId INT, p_productId INT, p_aantal INT, p_datumEerstVolgende DATE` | Voegt levering toe en hoogt magazijnvoorraad op. |
| **`sp_GetLeveranciersOverzichtPagination`** | `p_limit INT, p_offset INT` | Haalt leveranciers op met server-side pagination (max 4 per pagina). |
| **`sp_GetLeveranciersCount`** | Geen | Retourneert het totaal aantal geregistreerde leveranciers. |
| **`sp_GetLeverancierDetailsById`** | `p_id INT` | Haalt leverancier- en contactgegevens op via `INNER JOIN`. |
| **`sp_UpdateLeverancierEnContact`** | `p_id, p_naam, p_contactpersoon, p_leveranciernummer, p_mobiel, p_straat, p_huisnummer, p_postcode, p_stad` | Wijzigt leverancier en contactgegevens. |
