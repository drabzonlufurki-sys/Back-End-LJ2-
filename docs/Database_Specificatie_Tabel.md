# Database Specificatie Tabel - Magazijn Jamin

**Opleiding:** Software Developer (IO-SD-2509AB)  
**Vak:** Back-End Leerjaar 2 (BE-LJ2)  
**Opdracht:** BE-opdracht 03  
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

Het databasesysteem voor Jamin bestaat voor BE-opdracht 03 uit **zeven specificatietabellen**:
- **Contact**: Bevat de adres- en woonplaatsgegevens van de contactpersonen van leveranciers.
- **Leverancier**: Bevat de bedrijfsgegevens van de leveranciers met een foreign key naar `Contact`.
- **Product**: Bevat de productgegevens en unieke barcodes (Winegums is inactief).
- **Magazijn**: Bevat de voorraadadministratie (verpakkingseenheid en aantal aanwezig per product).
- **Allergeen**: Bevat de allergenen en bijbehorende omschrijvingen.
- **ProductPerAllergeen**: Koppeltabel (n:m relatie) tussen Product en Allergeen.
- **ProductPerLeverancier**: Koppeltabel en leveringsgeschiedenis (n:m relatie met attributen) tussen Leverancier en Product.

### Relaties:
- `Contact (1)` -> `(1..n) Leverancier` (via `Leverancier.ContactId`)
- `Product (1)` -> `(1) Magazijn` (via `Magazijn.ProductId`)
- `Product (1)` -> `(n) ProductPerAllergeen` (via `ProductPerAllergeen.ProductId`)
- `Allergeen (1)` -> `(n) ProductPerAllergeen` (via `ProductPerAllergeen.AllergeenId`)
- `Leverancier (1)` -> `(n) ProductPerLeverancier` (via `ProductPerLeverancier.LeverancierId`)
- `Product (1)` -> `(n) ProductPerLeverancier` (via `ProductPerLeverancier.ProductId`)

---

## 2. Systeemvelden

Conform de specificaties van BE-opdracht 03 bevat **elke tabel** in de database de volgende vier verplichte systeemvelden:

| Veldnaam | Datatype | Lengte/Formaat | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **IsActief** | BIT | 1 | Nee | `b'1'` (1) | Geeft aan of het record actief is (1) of inactief (0). |
| **Opmerking** | VARCHAR | 250 | Ja | `NULL` | Administratieve notitie bij het record. |
| **DatumAangemaakt** | DATETIME | 6 (microseconden) | Nee | `CURRENT_TIMESTAMP(6)` | Tijdstip waarop het record voor het eerst is ingevoerd. |
| **DatumGewijzigd** | DATETIME | 6 (microseconden) | Nee | `CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)` | Tijdstip waarop het record het laatst gewijzigd is. |

---

## 3. Tabel: Contact

Deze tabel registreert de adresgegevens van leveranciers (nieuw toegevoegd in Opdracht 03).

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

Deze tabel registreert alle leveranciers die snoepgoed leveren aan Jamin, gekoppeld aan hun contactadres.

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van de leverancier. |
| **Naam** | VARCHAR | 50 | - | Nee | - | Bedrijfsnaam (bijv. Astra Sweets). |
| **ContactPersoon** | VARCHAR | 50 | - | Nee | - | Naam contactpersoon. |
| **LeverancierNummer**| VARCHAR | 20 | UNIQUE | Nee | - | Uniek zakelijk leveranciernummer. |
| **Mobiel** | VARCHAR | 15 | UNIQUE | Nee | - | Telefoonnummer leverancier. |
| **ContactId** | INT UNSIGNED | - | FK | Nee | - | Verwijzing naar `Contact(Id)`. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld. |
| **Opmerking** | VARCHAR | 250 | - | Ja | `NULL` | Systeemveld. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld. |

---

## 5. Tabel: Product

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van het product. |
| **Naam** | VARCHAR | 50 | - | Nee | - | Naam van het product (bijv. Mintnopjes). |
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
| **Naam** | VARCHAR | 50 | - | Nee | - | Naam allergeen (bijv. Gluten). |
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
| **`sp_GetLeveranciersOverzicht`** | Geen | Haalt leveranciers op gesorteerd op diversiteit van geleverde producten aflopend. |
| **`sp_GetLeverancierById`** | `p_id INT` | Haalt basisgegevens van 1 leverancier op. |
| **`sp_GetGeleverdeProductenByLeverancier`** | `p_leverancierId INT` | Haalt geleverde producten op gesorteerd op magazijnvoorraad aflopend. |
| **`sp_AddProductLevering`** | `p_leverancierId INT, p_productId INT, p_aantal INT, p_datumEerstVolgende DATE` | Voegt levering toe en hoogt magazijnvoorraad op in één transactie. |
| **`sp_GetLeveranciersOverzichtPagination`** | `p_limit INT, p_offset INT` | Haalt leveranciers op met server-side pagination (max 4 per pagina). |
| **`sp_GetLeveranciersCount`** | Geen | Retourneert het totaal aantal geregistreerde leveranciers. |
| **`sp_GetLeverancierDetailsById`** | `p_id INT` | Haalt alle leverancier- én contactgegevens op via een INNER JOIN. |
| **`sp_UpdateLeverancierEnContact`** | `p_id INT, p_naam VARCHAR, p_contactpersoon VARCHAR, p_leveranciernummer VARCHAR, p_mobiel VARCHAR, p_straat VARCHAR, p_huisnummer VARCHAR, p_postcode VARCHAR, p_stad VARCHAR` | Wijzigt leverancier én contactgegevens; triggert fout bij duplicaat mobiel nummer (Scenario 02). |
