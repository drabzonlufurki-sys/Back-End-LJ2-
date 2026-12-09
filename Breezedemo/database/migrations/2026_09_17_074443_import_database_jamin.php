<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Runs the DDL/DML portion of script.sql via PDO (unprepared).
     * The stored procedures are also created directly via PDO unprepared statements.
     */
    public function up(): void
    {
        $sqlFile = database_path('script.sql');
        $fullSql = file_get_contents($sqlFile);

        // Split off stored procedures (everything before the first DELIMITER // or CREATE PROCEDURE)
        $delimiterPos = strpos($fullSql, 'DELIMITER //');
        if ($delimiterPos !== false) {
            $ddlDml = substr($fullSql, 0, $delimiterPos);
        } else {
            $ddlDml = $fullSql;
        }

        // Run DDL + DML statements through PDO
        DB::unprepared($ddlDml);

        // Define and create all Stored Procedures directly through PDO
        $procedures = [
            'sp_GetLeveranciersOverzicht' => "CREATE PROCEDURE sp_GetLeveranciersOverzicht()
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
END",

            'sp_GetLeverancierById' => "CREATE PROCEDURE sp_GetLeverancierById(IN p_id INT)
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
END",

            'sp_GetGeleverdeProductenByLeverancier' => "CREATE PROCEDURE sp_GetGeleverdeProductenByLeverancier(IN p_leverancierId INT)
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
END",

            'sp_AddProductLevering' => "CREATE PROCEDURE sp_AddProductLevering(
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
END",

            'sp_GetLeveranciersOverzichtPagination' => "CREATE PROCEDURE sp_GetLeveranciersOverzichtPagination(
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
END",

            'sp_GetLeveranciersCount' => "CREATE PROCEDURE sp_GetLeveranciersCount()
BEGIN
    SELECT COUNT(*) AS Total FROM Leverancier;
END",

            'sp_GetLeverancierDetailsById' => "CREATE PROCEDURE sp_GetLeverancierDetailsById(IN p_id INT)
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
END",

            'sp_UpdateLeverancierEnContact' => "CREATE PROCEDURE sp_UpdateLeverancierEnContact(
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

    SELECT COUNT(*) INTO v_duplicate_count
    FROM Leverancier
    WHERE Mobiel = p_mobiel AND Id != p_id;

    IF v_duplicate_count > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens';
    END IF;

    UPDATE Leverancier
    SET 
        Naam = p_naam,
        ContactPersoon = p_contactpersoon,
        LeverancierNummer = p_leveranciernummer,
        Mobiel = p_mobiel,
        DatumGewijzigd = NOW(6)
    WHERE Id = p_id;

    UPDATE Contact c
    INNER JOIN Leverancier l ON c.Id = l.ContactId
    SET 
        c.Straat = p_straat,
        c.Huisnummer = p_huisnummer,
        c.Postcode = p_postcode,
        c.Stad = p_stad,
        c.DatumGewijzigd = NOW(6)
    WHERE l.Id = p_id;
END",
            'sp_GetAllAllergenen' => "CREATE PROCEDURE sp_GetAllAllergenen()
BEGIN
    SELECT 
        Id,
        Naam,
        Omschrijving
    FROM Allergeen
    WHERE IsActief = 1
    ORDER BY Naam ASC;
END",
            'sp_GetProductenMetAllergenen' => "CREATE PROCEDURE sp_GetProductenMetAllergenen(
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
END",
            'sp_GetProductenMetAllergenenCount' => "CREATE PROCEDURE sp_GetProductenMetAllergenenCount(IN p_allergeenId INT)
BEGIN
    SELECT COUNT(*) AS Total
    FROM Product p
    INNER JOIN ProductPerAllergeen ppa ON p.Id = ppa.ProductId
    INNER JOIN Allergeen a ON ppa.AllergeenId = a.Id
    WHERE ppa.IsActief = 1
      AND a.IsActief = 1
      AND (p_allergeenId IS NULL OR p_allergeenId = 0 OR a.Id = p_allergeenId);
END",
            'sp_GetLeverancierGegevensByProductId' => "CREATE PROCEDURE sp_GetLeverancierGegevensByProductId(IN p_productId INT)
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
END",
        ];

        foreach ($procedures as $name => $body) {
            DB::unprepared("DROP PROCEDURE IF EXISTS {$name}");
            DB::unprepared($body);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetLeverancierGegevensByProductId');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetProductenMetAllergenenCount');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetProductenMetAllergenen');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetAllAllergenen');
        DB::statement('DROP PROCEDURE IF EXISTS sp_UpdateLeverancierEnContact');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetLeverancierDetailsById');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetLeveranciersCount');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetLeveranciersOverzichtPagination');
        DB::statement('DROP PROCEDURE IF EXISTS sp_AddProductLevering');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetGeleverdeProductenByLeverancier');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetLeverancierById');
        DB::statement('DROP PROCEDURE IF EXISTS sp_GetLeveranciersOverzicht');
        DB::statement('DROP TABLE IF EXISTS ProductPerLeverancier');
        DB::statement('DROP TABLE IF EXISTS ProductPerAllergeen');
        DB::statement('DROP TABLE IF EXISTS Magazijn');
        DB::statement('DROP TABLE IF EXISTS Allergeen');
        DB::statement('DROP TABLE IF EXISTS Product');
        DB::statement('DROP TABLE IF EXISTS Leverancier');
        DB::statement('DROP TABLE IF EXISTS Contact');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
