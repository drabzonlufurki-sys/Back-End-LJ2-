<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Runs the DDL/DML portion of script.sql via PDO (unprepared).
     * The stored procedures are created separately via MySQL CLI because
     * PDO cannot handle the DELIMITER syntax required for multi-statement procedures.
     */
    public function up(): void
    {
        $sqlFile = database_path('script.sql');
        $fullSql = file_get_contents($sqlFile);

        // Split off stored procedures (everything from first DELIMITER // to end)
        // Everything before the stored procedures can be run through PDO
        $delimiterPos = strpos($fullSql, 'DELIMITER //');
        if ($delimiterPos !== false) {
            $ddlDml = substr($fullSql, 0, $delimiterPos);
        } else {
            $ddlDml = $fullSql;
        }

        // Run DDL + DML statements through PDO
        DB::unprepared($ddlDml);

        // Create stored procedures using raw MySQL CLI (bypasses DELIMITER limitation)
        $dbConfig  = config('database.connections.mysql');
        $host      = $dbConfig['host'];
        $port      = $dbConfig['port'];
        $database  = $dbConfig['database'];
        $username  = $dbConfig['username'];
        $password  = $dbConfig['password'];

        $mysqlBin = 'C:\\wamp64\\bin\\mysql\\mysql8.4.7\\bin\\mysql.exe';
        if (!file_exists($mysqlBin)) {
            // Fallback to PATH
            $mysqlBin = 'mysql';
        }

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
        ];

        foreach ($procedures as $name => $body) {
            $passArg = $password !== '' ? "-p{$password}" : '';
            $dropAndCreate = "DROP PROCEDURE IF EXISTS {$name}; {$body}";
            $cmd = "\"{$mysqlBin}\" -h{$host} -P{$port} -u{$username} {$passArg} {$database} --delimiter=\"//\" -e \"DROP PROCEDURE IF EXISTS {$name}// {$body}//\" 2>&1";
            exec($cmd, $output, $retCode);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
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
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
