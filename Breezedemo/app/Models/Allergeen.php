<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use PDO;

class Allergeen extends Model
{
    use HasFactory;

    protected $table = 'Allergeen';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Naam',
        'Omschrijving',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    /**
     * Haal alle allergenen op van een gekozen product, gesorteerd op Naam oplopend.
     * Maakt gebruik van OOP en PDO prepared statements conform de projectrichtlijnen.
     *
     * @param int $productId
     * @return array
     */
    public static function getAllergenenByProductId(int $productId): array
    {
        $pdo = DB::connection()->getPdo();

        $sql = "SELECT 
                    a.Id,
                    a.Naam,
                    a.Omschrijving
                FROM Allergeen a
                INNER JOIN ProductPerAllergeen ppa ON a.Id = ppa.AllergeenId
                WHERE ppa.ProductId = :productId
                  AND a.IsActief = 1
                  AND ppa.IsActief = 1
                ORDER BY a.Naam ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Haal alle actieve allergenen op voor de keuzelijst (Opdracht 04).
     * Maakt gebruik van OOP, PDO en sp_GetAllAllergenen.
     *
     * @return array
     */
    public static function getAllAllergenen(): array
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_GetAllAllergenen()");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $results;
    }

    /**
     * Haal producten met allergenen op (optioneel gefilterd op allergeenId) met server-side pagination.
     * Maakt gebruik van OOP, PDO en sp_GetProductenMetAllergenen.
     *
     * @param int|null $allergeenId
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public static function getProductenMetAllergenen(?int $allergeenId, int $limit, int $offset): array
    {
        $pdo = DB::connection()->getPdo();
        $filterId = $allergeenId ?? 0;

        $stmt = $pdo->prepare("CALL sp_GetProductenMetAllergenen(:allergeenId, :limit, :offset)");
        $stmt->bindParam(':allergeenId', $filterId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $results;
    }

    /**
     * Haal het totaal aantal producten met allergenen op t.b.v. pagination.
     * Maakt gebruik van OOP, PDO en sp_GetProductenMetAllergenenCount.
     *
     * @param int|null $allergeenId
     * @return int
     */
    public static function getProductenMetAllergenenCount(?int $allergeenId): int
    {
        $pdo = DB::connection()->getPdo();
        $filterId = $allergeenId ?? 0;

        $stmt = $pdo->prepare("CALL sp_GetProductenMetAllergenenCount(:allergeenId)");
        $stmt->bindParam(':allergeenId', $filterId, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $row ? (int)$row->Total : 0;
    }
}
