-- ============================================================================
-- Database Script voor Jamin Magazijn & Beheer
-- Opdracht: BE-opdracht 04 (IO-SD-2509AB)
-- Bevat 7 specificatietabellen met relaties, systeemvelden, initiële dataset en Stored Procedures
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS ProductPerLeverancier;
DROP TABLE IF EXISTS ProductPerAllergeen;
DROP TABLE IF EXISTS Magazijn;
DROP TABLE IF EXISTS Allergeen;
DROP TABLE IF EXISTS Product;
DROP TABLE IF EXISTS Leverancier;
DROP TABLE IF EXISTS Contact;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- Tabel 1: Contact
-- ----------------------------------------------------------------------------
CREATE TABLE Contact (
    Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Straat VARCHAR(50) NOT NULL,
    Huisnummer VARCHAR(10) NOT NULL,
    Postcode VARCHAR(10) NOT NULL,
    Stad VARCHAR(50) NOT NULL,
    IsActief BIT(1) NOT NULL DEFAULT b'1',
    Opmerking VARCHAR(250) NULL DEFAULT NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel 2: Leverancier
-- ----------------------------------------------------------------------------
CREATE TABLE Leverancier (
    Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Naam VARCHAR(50) NOT NULL,
    ContactPersoon VARCHAR(50) NOT NULL,
    LeverancierNummer VARCHAR(20) NOT NULL UNIQUE,
    Mobiel VARCHAR(15) NOT NULL UNIQUE,
    ContactId INT UNSIGNED NULL DEFAULT NULL,
    IsActief BIT(1) NOT NULL DEFAULT b'1',
    Opmerking VARCHAR(250) NULL DEFAULT NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT fk_leverancier_contact FOREIGN KEY (ContactId) 
        REFERENCES Contact (Id) 
        ON DELETE SET NULL 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel 3: Product
-- ----------------------------------------------------------------------------
CREATE TABLE Product (
    Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Naam VARCHAR(50) NOT NULL,
    Barcode VARCHAR(13) NOT NULL UNIQUE,
    IsActief BIT(1) NOT NULL DEFAULT b'1',
    Opmerking VARCHAR(250) NULL DEFAULT NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel 4: Magazijn
-- ----------------------------------------------------------------------------
CREATE TABLE Magazijn (
    Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ProductId INT UNSIGNED NOT NULL,
    VerpakkingsEenheid DECIMAL(4,1) NOT NULL,
    AantalAanwezig INT NULL DEFAULT NULL,
    IsActief BIT(1) NOT NULL DEFAULT b'1',
    Opmerking VARCHAR(250) NULL DEFAULT NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT fk_magazijn_product FOREIGN KEY (ProductId) 
        REFERENCES Product (Id) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel 5: Allergeen
-- ----------------------------------------------------------------------------
CREATE TABLE Allergeen (
    Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Naam VARCHAR(50) NOT NULL,
    Omschrijving VARCHAR(255) NOT NULL,
    IsActief BIT(1) NOT NULL DEFAULT b'1',
    Opmerking VARCHAR(250) NULL DEFAULT NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel 6: ProductPerAllergeen
-- ----------------------------------------------------------------------------
CREATE TABLE ProductPerAllergeen (
    Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ProductId INT UNSIGNED NOT NULL,
    AllergeenId INT UNSIGNED NOT NULL,
    IsActief BIT(1) NOT NULL DEFAULT b'1',
    Opmerking VARCHAR(250) NULL DEFAULT NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT fk_ppa_product FOREIGN KEY (ProductId) 
        REFERENCES Product (Id) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    CONSTRAINT fk_ppa_allergeen FOREIGN KEY (AllergeenId) 
        REFERENCES Allergeen (Id) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel 7: ProductPerLeverancier
-- ----------------------------------------------------------------------------
CREATE TABLE ProductPerLeverancier (
    Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    LeverancierId INT UNSIGNED NOT NULL,
    ProductId INT UNSIGNED NOT NULL,
    DatumLevering DATE NOT NULL,
    Aantal INT NOT NULL,
    DatumEerstVolgendeLevering DATE NULL DEFAULT NULL,
    IsActief BIT(1) NOT NULL DEFAULT b'1',
    Opmerking VARCHAR(250) NULL DEFAULT NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
    CONSTRAINT fk_ppl_leverancier FOREIGN KEY (LeverancierId) 
        REFERENCES Leverancier (Id) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    CONSTRAINT fk_ppl_product FOREIGN KEY (ProductId) 
        REFERENCES Product (Id) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Data Invoer: Contact (Tabel 7 van opdracht 03)
-- ============================================================================
INSERT INTO Contact (Id, Straat, Huisnummer, Postcode, Stad) VALUES
(1, 'Van Gilslaan', '34', '1045CB', 'Hilvarenbeek'),
(2, 'Den Dolderpad', '2', '1067RC', 'Utrecht'),
(3, 'Fredo Raalteweg', '257', '1236OP', 'Nijmegen'),
(4, 'Bertrand Russellhof', '21', '2034AP', 'Den Haag'),
(5, 'Leon van Bonstraat', '213', '145XC', 'Lunteren'),
(6, 'Bea van Lingenlaan', '234', '2197FG', 'Sint Pancras');

-- ============================================================================
-- Data Invoer: Leverancier (Inclusief ContactId)
-- ============================================================================
INSERT INTO Leverancier (Id, Naam, ContactPersoon, LeverancierNummer, Mobiel, ContactId) VALUES
(1, 'Venco', 'Bert van Linge', 'L1029384719', '06-28493827', 1),
(2, 'Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734', 2),
(3, 'Haribo', 'Sven Stalman', 'L1029324748', '06-24383291', 3),
(4, 'Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823', 4),
(5, 'De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234', 5),
(6, 'Quality Street', 'Johan Nooij', 'L1029234586', '06-23458456', 6),
(7, 'Hom Ken Food', 'Hom Ken', 'L1029234599', '06-23458477', NULL);

-- ============================================================================
-- Data Invoer: Product (Winegums IsActief = 0 conform specificatie)
-- ============================================================================
INSERT INTO Product (Id, Naam, Barcode, IsActief) VALUES
(1, 'Mintnopjes', '8719587231278', b'1'),
(2, 'Schoolkrijt', '8719587326713', b'1'),
(3, 'Honingdrop', '8719587327836', b'1'),
(4, 'Zure Beren', '8719587321441', b'1'),
(5, 'Cola Flesjes', '8719587321237', b'1'),
(6, 'Turtles', '8719587322245', b'1'),
(7, 'Witte Muizen', '8719587328256', b'1'),
(8, 'Reuzen Slangen', '8719587325641', b'1'),
(9, 'Zoute Rijen', '8719587322739', b'1'),
(10, 'Winegums', '8719587327527', b'0'),
(11, 'Drop Munten', '8719587322345', b'1'),
(12, 'Kruis Drop', '8719587322265', b'1'),
(13, 'Zoute Ruitjes', '8719587323256', b'1'),
(14, 'Drop ninja’s', '8719587323277', b'1');

-- ============================================================================
-- Data Invoer: Magazijn
-- ============================================================================
INSERT INTO Magazijn (Id, ProductId, VerpakkingsEenheid, AantalAanwezig) VALUES
(1, 1, 5, 453),
(2, 2, 2.5, 400),
(3, 3, 5, 1),
(4, 4, 1, 800),
(5, 5, 3, 234),
(6, 6, 2, 345),
(7, 7, 1, 795),
(8, 8, 10, 233),
(9, 9, 2.5, 123),
(10, 10, 3, NULL),
(11, 11, 2, 367),
(12, 12, 1, 467),
(13, 13, 5, 20);

-- ============================================================================
-- Data Invoer: Allergeen
-- ============================================================================
INSERT INTO Allergeen (Id, Naam, Omschrijving) VALUES
(1, 'Gluten', 'Dit product bevat gluten'),
(2, 'Gelatine', 'Dit product bevat gelatine'),
(3, 'AZO-Kleurstof', 'Dit product bevat AZO-kleurstoffen'),
(4, 'Lactose', 'Dit product bevat lactose'),
(5, 'Soja', 'Dit product bevat soja');

-- ============================================================================
-- Data Invoer: ProductPerAllergeen
-- ============================================================================
INSERT INTO ProductPerAllergeen (Id, ProductId, AllergeenId) VALUES
(1, 1, 2),
(2, 1, 1),
(3, 1, 3),
(4, 3, 4),
(5, 6, 5),
(6, 9, 2),
(7, 9, 5),
(8, 10, 2),
(9, 12, 4),
(10, 13, 1),
(11, 13, 4),
(12, 13, 5),
(13, 14, 5);

-- ============================================================================
-- Data Invoer: ProductPerLeverancier
-- ============================================================================
INSERT INTO ProductPerLeverancier (Id, LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering) VALUES
(1, 1, 1, '2024-11-09', 23, '2024-11-16'),
(2, 1, 1, '2024-11-18', 21, '2024-11-25'),
(3, 1, 2, '2024-11-09', 12, '2024-11-16'),
(4, 1, 3, '2024-11-10', 11, '2024-11-17'),
(5, 2, 4, '2024-11-14', 16, '2024-11-21'),
(6, 2, 4, '2024-11-21', 23, '2024-11-28'),
(7, 2, 5, '2024-11-14', 45, '2024-11-21'),
(8, 2, 6, '2024-11-14', 30, '2024-11-21'),
(9, 3, 7, '2024-11-12', 12, '2024-11-19'),
(10, 3, 7, '2024-11-19', 23, '2024-11-26'),
(11, 3, 8, '2024-11-10', 12, '2024-11-17'),
(12, 3, 9, '2024-11-11', 1, '2024-11-18'),
(13, 4, 10, '2024-11-16', 24, '2024-11-30'),
(14, 5, 11, '2024-11-10', 47, '2024-11-17'),
(15, 5, 11, '2024-11-19', 60, '2024-11-26'),
(16, 5, 12, '2024-11-11', 45, NULL),
(17, 5, 13, '2024-11-12', 23, NULL),
(18, 7, 14, '2024-11-14', 20, NULL);

-- ============================================================================
-- STORED PROCEDURES (Verplicht conform opdracht)
-- ============================================================================

DROP PROCEDURE IF EXISTS sp_GetLeveranciersOverzicht;
DELIMITER //
CREATE PROCEDURE sp_GetLeveranciersOverzicht()
BEGIN
    SELECT 
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        COUNT(DISTINCT ppl.ProductId) AS AantalVerschillendeProducten
    FROM Leverancier l
    LEFT JOIN ProductPerLeverancier ppl ON l.Id = ppl.LeverancierId
    GROUP BY l.Id, l.Naam, l.ContactPersoon, l.LeverancierNummer, l.Mobiel
    ORDER BY AantalVerschillendeProducten DESC;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetLeverancierById;
DELIMITER //
CREATE PROCEDURE sp_GetLeverancierById(IN p_id INT)
BEGIN
    SELECT 
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        l.ContactId,
        l.IsActief
    FROM Leverancier l
    WHERE l.Id = p_id
    LIMIT 1;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetGeleverdeProductenByLeverancier;
DELIMITER //
CREATE PROCEDURE sp_GetGeleverdeProductenByLeverancier(IN p_leverancierId INT)
BEGIN
    SELECT 
        p.Id AS ProductId,
        p.Naam AS ProductNaam,
        p.Barcode,
        p.IsActief AS ProductIsActief,
        m.AantalAanwezig,
        m.VerpakkingsEenheid,
        MAX(ppl.DatumLevering) AS LaatsteLevering
    FROM ProductPerLeverancier ppl
    INNER JOIN Product p ON ppl.ProductId = p.Id
    LEFT JOIN Magazijn m ON p.Id = m.ProductId
    WHERE ppl.LeverancierId = p_leverancierId
    GROUP BY p.Id, p.Naam, p.Barcode, p.IsActief, m.AantalAanwezig, m.VerpakkingsEenheid
    ORDER BY m.AantalAanwezig DESC;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_AddProductLevering;
DELIMITER //
CREATE PROCEDURE sp_AddProductLevering(
    IN p_leverancierId INT,
    IN p_productId INT,
    IN p_aantal INT,
    IN p_datumEerstVolgende DATE
)
BEGIN
    INSERT INTO ProductPerLeverancier (
        LeverancierId,
        ProductId,
        DatumLevering,
        Aantal,
        DatumEerstVolgendeLevering,
        IsActief,
        Opmerking,
        DatumAangemaakt,
        DatumGewijzigd
    ) VALUES (
        p_leverancierId,
        p_productId,
        CURDATE(),
        p_aantal,
        p_datumEerstVolgende,
        b'1',
        NULL,
        NOW(6),
        NOW(6)
    );

    UPDATE Magazijn 
    SET 
        AantalAanwezig = COALESCE(AantalAanwezig, 0) + p_aantal,
        DatumGewijzigd = NOW(6)
    WHERE ProductId = p_productId;
END //
DELIMITER ;

-- ============================================================================
-- STORED PROCEDURES VOOR OPDRACHT 03 (Wijzigen Leverancier & Pagination)
-- ============================================================================

DROP PROCEDURE IF EXISTS sp_GetLeveranciersOverzichtPagination;
DELIMITER //
CREATE PROCEDURE sp_GetLeveranciersOverzichtPagination(
    IN p_limit INT,
    IN p_offset INT
)
BEGIN
    SELECT 
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel
    FROM Leverancier l
    ORDER BY l.Id ASC
    LIMIT p_limit OFFSET p_offset;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetLeveranciersCount;
DELIMITER //
CREATE PROCEDURE sp_GetLeveranciersCount()
BEGIN
    SELECT COUNT(*) AS Total FROM Leverancier;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetLeverancierDetailsById;
DELIMITER //
CREATE PROCEDURE sp_GetLeverancierDetailsById(IN p_id INT)
BEGIN
    SELECT 
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        c.Id AS ContactId,
        c.Straat,
        c.Huisnummer,
        c.Postcode,
        c.Stad
    FROM Leverancier l
    INNER JOIN Contact c ON l.ContactId = c.Id
    WHERE l.Id = p_id
    LIMIT 1;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_UpdateLeverancierEnContact;
DELIMITER //
CREATE PROCEDURE sp_UpdateLeverancierEnContact(
    IN p_id INT,
    IN p_naam VARCHAR(50),
    IN p_contactpersoon VARCHAR(50),
    IN p_leveranciernummer VARCHAR(20),
    IN p_mobiel VARCHAR(15),
    IN p_straat VARCHAR(50),
    IN p_huisnummer VARCHAR(10),
    IN p_postcode VARCHAR(10),
    IN p_stad VARCHAR(50)
)
BEGIN
    DECLARE v_duplicate_count INT DEFAULT 0;

    -- Controleer of het mobiele nummer al bestaat bij een andere leverancier (Scenario 02)
    SELECT COUNT(*) INTO v_duplicate_count
    FROM Leverancier
    WHERE Mobiel = p_mobiel AND Id != p_id;

    IF v_duplicate_count > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens';
    END IF;

    -- Update Leverancier
    UPDATE Leverancier
    SET 
        Naam = p_naam,
        ContactPersoon = p_contactpersoon,
        LeverancierNummer = p_leveranciernummer,
        Mobiel = p_mobiel,
        DatumGewijzigd = NOW(6)
    WHERE Id = p_id;

    -- Update Contact behorend bij deze leverancier
    UPDATE Contact c
    INNER JOIN Leverancier l ON c.Id = l.ContactId
    SET 
        c.Straat = p_straat,
        c.Huisnummer = p_huisnummer,
        c.Postcode = p_postcode,
        c.Stad = p_stad,
        c.DatumGewijzigd = NOW(6)
    WHERE l.Id = p_id;
END //
DELIMITER ;

-- ============================================================================
-- STORED PROCEDURES VOOR OPDRACHT 04 (Overzicht Allergenen & Leverancier Info)
-- ============================================================================

DROP PROCEDURE IF EXISTS sp_GetAllAllergenen;
DELIMITER //
CREATE PROCEDURE sp_GetAllAllergenen()
BEGIN
    SELECT 
        Id,
        Naam,
        Omschrijving
    FROM Allergeen
    WHERE IsActief = 1
    ORDER BY Naam ASC;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetProductenMetAllergenen;
DELIMITER //
CREATE PROCEDURE sp_GetProductenMetAllergenen(
    IN p_allergeenId INT,
    IN p_limit INT,
    IN p_offset INT
)
BEGIN
    SELECT 
        p.Id AS ProductId,
        p.Naam AS ProductNaam,
        a.Id AS AllergeenId,
        a.Naam AS AllergeenNaam,
        a.Omschrijving,
        COALESCE(m.AantalAanwezig, 0) AS AantalAanwezig
    FROM Product p
    INNER JOIN ProductPerAllergeen ppa ON p.Id = ppa.ProductId
    INNER JOIN Allergeen a ON ppa.AllergeenId = a.Id
    LEFT JOIN Magazijn m ON p.Id = m.ProductId
    WHERE ppa.IsActief = 1
      AND a.IsActief = 1
      AND (p_allergeenId IS NULL OR p_allergeenId = 0 OR a.Id = p_allergeenId)
    ORDER BY p.Naam ASC, a.Naam ASC
    LIMIT p_limit OFFSET p_offset;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetProductenMetAllergenenCount;
DELIMITER //
CREATE PROCEDURE sp_GetProductenMetAllergenenCount(IN p_allergeenId INT)
BEGIN
    SELECT COUNT(*) AS Total
    FROM Product p
    INNER JOIN ProductPerAllergeen ppa ON p.Id = ppa.ProductId
    INNER JOIN Allergeen a ON ppa.AllergeenId = a.Id
    WHERE ppa.IsActief = 1
      AND a.IsActief = 1
      AND (p_allergeenId IS NULL OR p_allergeenId = 0 OR a.Id = p_allergeenId);
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_GetLeverancierGegevensByProductId;
DELIMITER //
CREATE PROCEDURE sp_GetLeverancierGegevensByProductId(IN p_productId INT)
BEGIN
    SELECT DISTINCT
        l.Id AS LeverancierId,
        l.Naam AS LeverancierNaam,
        l.ContactPersoon,
        l.Mobiel,
        l.ContactId,
        c.Stad,
        c.Straat,
        c.Huisnummer,
        p.Naam AS ProductNaam
    FROM Product p
    INNER JOIN ProductPerLeverancier ppl ON p.Id = ppl.ProductId
    INNER JOIN Leverancier l ON ppl.LeverancierId = l.Id
    LEFT JOIN Contact c ON l.ContactId = c.Id
    WHERE p.Id = p_productId
      AND l.IsActief = 1
    LIMIT 1;
END //
DELIMITER ;
