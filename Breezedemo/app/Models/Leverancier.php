<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use PDO;

class Leverancier extends Model
{
    use HasFactory;

    protected $table = 'Leverancier';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Naam',
        'ContactPersoon',
        'LeverancierNummer',
        'Mobiel',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    /**
     * Haal de leveranciergegevens op die bij een bepaald product horen.
     * Maakt gebruik van een PDO prepared statement.
     *
     * @param int $productId
     * @return object|null
     */
    public static function getLeverancierByProductId(int $productId): ?object
    {
        $pdo = DB::connection()->getPdo();

        $sql = "SELECT DISTINCT 
                    l.Id,
                    l.Naam,
                    l.ContactPersoon,
                    l.LeverancierNummer,
                    l.Mobiel
                FROM Leverancier l
                INNER JOIN ProductPerLeverancier ppl ON l.Id = ppl.LeverancierId
                WHERE ppl.ProductId = :productId
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return $result ?: null;
    }

    /**
     * Haal het overzicht van alle leveranciers op inclusief het aantal verschillende
     * producten dat zij leveren, gesorteerd op aantal verschillende producten aflopend.
     * Maakt gebruik van OOP, PDO en de Stored Procedure sp_GetLeveranciersOverzicht.
     *
     * @return array
     */
    public static function getLeveranciersOverzicht(): array
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_GetLeveranciersOverzicht()");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $results;
    }

    /**
     * Haal leveranciergegevens op via Id met behulp van Stored Procedure sp_GetLeverancierById en PDO.
     *
     * @param int $id
     * @return object|null
     */
    public static function getLeverancierById(int $id): ?object
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_GetLeverancierById(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $result ?: null;
    }
}
