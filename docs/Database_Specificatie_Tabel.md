# Database Specificatie Tabel - Magazijn Jamin

**Opleiding:** Software Developer (IO-SD-2509AB)  
**Vak:** Back-End Leerjaar 2 (BE-LJ2)  
**Opdracht:** BE-opdracht 02  
**Bedrijf:** Jamin  
**Database Managementsysteem:** MySQL / MariaDB (InnoDB)

---

## Inhoudsopgave
1. [Overzicht Tabellen & Relaties (ERD concept)](#1-overzicht-tabellen--relaties)
2. [Systeemvelden](#2-systeemvelden)
3. [Tabel: Leverancier](#3-tabel-leverancier)
4. [Tabel: Product](#4-tabel-product)
5. [Tabel: Magazijn](#5-tabel-magazijn)
6. [Tabel: Allergeen](#6-tabel-allergeen)
7. [Tabel: ProductPerAllergeen](#7-tabel-productperallergeen)
8. [Tabel: ProductPerLeverancier](#8-tabel-productperleverancier)
9. [Stored Procedures](#9-stored-procedures)

---

## 1. Overzicht Tabellen & Relaties

Het databasesysteem voor Jamin bestaat uit zes hoofdspecificatietabellen:
- **Leverancier**: Bevat de gegevens van leveranciers van Jamin (incl. nieuw record Quality Street).
- **Product**: Bevat de productgegevens en unieke barcodes (Winegums is inactief gezet).
- **Magazijn**: Bevat de voorraadadministratie (verpakkingseenheid en aantal aanwezig per product).
- **Allergeen**: Bevat de allergenen en de bijbehorende omschrijving.
- **ProductPerAllergeen**: Koppeltabel (n:m relatie) tussen Product en Allergeen.
- **ProductPerLeverancier**: Koppeltabel en leveringsgeschiedenis (n:m relatie met attributen) tussen Leverancier en Product (November 2024 data).

### Relaties:
- `Product (1)` -> `(1) Magazijn` (via `Magazijn.ProductId`)
- `Product (1)` -> `(n) ProductPerAllergeen` (via `ProductPerAllergeen.ProductId`)
- `Allergeen (1)` -> `(n) ProductPerAllergeen` (via `ProductPerAllergeen.AllergeenId`)
- `Leverancier (1)` -> `(n) ProductPerLeverancier` (via `ProductPerLeverancier.LeverancierId`)
- `Product (1)` -> `(n) ProductPerLeverancier` (via `ProductPerLeverancier.ProductId`)

---

## 2. Systeemvelden

Conform de richtlijnen van BE-opdracht 02 bevat **elke tabel** in de database de volgende vier verplichte systeemvelden:

| Veldnaam | Datatype | Lengte/Formaat | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **IsActief** | BIT | 1 | Nee | `b'1'` (1) | Geeft aan of het record actief is (1) of inactief/uit productie (0). |
| **Opmerking** | VARCHAR | 255 | Ja | `NULL` | Eventuele toelichting of administratieve notitie bij het record. |
| **DatumAangemaakt** | DATETIME | 6 (microseconden) | Nee | `CURRENT_TIMESTAMP(6)` | Tijdstip waarop het record voor het eerst is ingevoerd. |
| **DatumGewijzigd** | DATETIME | 6 (microseconden) | Nee | `CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)` | Tijdstip waarop het record het laatst gewijzigd is. |

---

## 3. Tabel: Leverancier

Deze tabel registreert alle leveranciers die snoepgoed leveren aan het magazijn van Jamin. Er is een 6e leverancier (Quality Street) toegevoegd.

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van de leverancier. |
| **Naam** | VARCHAR | 50 | - | Nee | - | Bedrijfsnaam van de leverancier (bijv. Venco, Quality Street). |
| **ContactPersoon** | VARCHAR | 50 | - | Nee | - | Naam van de contactpersoon bij de leverancier. |
| **LeverancierNummer**| VARCHAR | 20 | UNIQUE | Nee | - | Zakelijk uniek leveranciernummer (bijv. L1029384719). |
| **Mobiel** | VARCHAR | 15 | - | Nee | - | Telefoonnummer van de leverancier / contactpersoon. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld: actieve status. |
| **Opmerking** | VARCHAR | 255 | - | Ja | `NULL` | Systeemveld: opmerking. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: aanmaakdatum. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: wijzigingsdatum. |

---

## 4. Tabel: Product

Deze tabel bevat de basisgegevens van alle snoepwaren en producten die Jamin voert.

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van het product. |
| **Naam** | VARCHAR | 50 | - | Nee | - | Naam van het product (bijv. Mintnopjes, Winegums). |
| **Barcode** | VARCHAR | 13 | UNIQUE | Nee | - | 13-cijferige EAN-barcode van het product. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld: actieve status (`b'0'` voor Winegums: niet meer geproduceerd). |
| **Opmerking** | VARCHAR | 255 | - | Ja | `NULL` | Systeemveld: opmerking. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: aanmaakdatum. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: wijzigingsdatum. |

---

## 5. Tabel: Magazijn

Deze tabel beheert de fysieke voorraadstatus van de producten in het centrale Jamin magazijn.

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van de magazijnlocatie/regel. |
| **ProductId** | INT UNSIGNED | - | FK | Nee | - | Verwijzing naar `Product(Id)`. |
| **VerpakkingsEenheid**| DECIMAL | (4,1) | - | Nee | - | Gewicht per verpakkingseenheid in kilogram (bijv. 5.0, 2.5). |
| **AantalAanwezig** | INT | - | - | Ja | `NULL` | Aantal stuks in voorraad. Mag `NULL` zijn (bijv. Winegums heeft geen voorraad). |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld: actieve status. |
| **Opmerking** | VARCHAR | 255 | - | Ja | `NULL` | Systeemveld: opmerking. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: aanmaakdatum. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: wijzigingsdatum. |

---

## 6. Tabel: Allergeen

Deze tabel bevat de allergenenlijst voor voedselveiligheid.

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek identificatienummer van het allergeen. |
| **Naam** | VARCHAR | 50 | - | Nee | - | Naam van het allergeen (bijv. Gluten, Gelatine, Lactose, Soja). |
| **Omschrijving** | VARCHAR | 255 | - | Nee | - | Beschrijving van het allergeen (bijv. 'Dit product bevat gluten'). |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld: actieve status. |
| **Opmerking** | VARCHAR | 255 | - | Ja | `NULL` | Systeemveld: opmerking. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: aanmaakdatum. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: wijzigingsdatum. |

---

## 7. Tabel: ProductPerAllergeen

Koppeltabel tussen Producten en Allergenen.

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek koppel-ID. |
| **ProductId** | INT UNSIGNED | - | FK | Nee | - | Verwijst naar `Product(Id)`. |
| **AllergeenId** | INT UNSIGNED | - | FK | Nee | - | Verwijst naar `Allergeen(Id)`. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld: actieve status. |
| **Opmerking** | VARCHAR | 255 | - | Ja | `NULL` | Systeemveld: opmerking. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: aanmaakdatum. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: wijzigingsdatum. |

---

## 8. Tabel: ProductPerLeverancier

Koppeltabel en leveringstracking tussen Leveranciers en Producten.

| Veldnaam | Datatype | Lengte | Sleutel | Nullable | Default | Toelichting |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Id** | INT UNSIGNED | - | PK | Nee | AUTO_INCREMENT | Uniek leverings-ID. |
| **LeverancierId** | INT UNSIGNED | - | FK | Nee | - | Verwijst naar `Leverancier(Id)`. |
| **ProductId** | INT UNSIGNED | - | FK | Nee | - | Verwijst naar `Product(Id)`. |
| **DatumLevering** | DATE | - | - | Nee | - | Datum waarop de levering heeft plaatsgevonden. |
| **Aantal** | INT | - | - | Nee | - | Geleverd aantal producten. |
| **DatumEerstVolgendeLevering**| DATE | - | - | Ja | `NULL` | Verwachte datum van de eerstvolgende levering. Mag `NULL` zijn. |
| **IsActief** | BIT | 1 | - | Nee | `b'1'` | Systeemveld: actieve status. |
| **Opmerking** | VARCHAR | 255 | - | Ja | `NULL` | Systeemveld: opmerking. |
| **DatumAangemaakt** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: aanmaakdatum. |
| **DatumGewijzigd** | DATETIME | 6 | - | Nee | `CURRENT_TIMESTAMP(6)` | Systeemveld: wijzigingsdatum. |

---

## 9. Stored Procedures

Conform de verplichting in BE-opdracht 02 worden data-operaties uitgevoerd via Stored Procedures en PDO:

1. **`sp_GetLeveranciersOverzicht`**:
   - Haalt alle leveranciers op inclusief het aantal unieke geleverde producten (`COUNT(DISTINCT ProductId)`).
   - Sorteert aflopend op het veld `AantalVerschillendeProducten` (`ORDER BY AantalVerschillendeProducten DESC`).
2. **`sp_GetLeverancierById(IN p_id INT)`**:
   - Haalt de contact- en identificatiegegevens op van een individuele leverancier.
3. **`sp_GetGeleverdeProductenByLeverancier(IN p_leverancierId INT)`**:
   - Haalt alle geleverde producten op voor een leverancier, met actuele voorraad in het magazijn, verpakkingseenheid en datum van de laatste levering (`MAX(DatumLevering)`).
   - Sorteert aflopend op het veld `Aantal in Magazijn` (`ORDER BY m.AantalAanwezig DESC`).
4. **`sp_AddProductLevering(IN p_leverancierId INT, IN p_productId INT, IN p_aantal INT, IN p_datumEerstVolgende DATE)`**:
   - Registreert een nieuwe levering in `ProductPerLeverancier` met leverdatum vandaag (`CURDATE()`).
   - Verhoogt de voorraad in `Magazijn` met het geleverde aantal (`AantalAanwezig + p_aantal`).
   - Werkt `DatumGewijzigd` automatisch bij.
