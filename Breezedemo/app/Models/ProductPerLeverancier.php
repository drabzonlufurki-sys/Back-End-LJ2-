<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use PDO;

class ProductPerLeverancier extends Model
{
    use HasFactory;

    protected $table = 'ProductPerLeverancier';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'LeverancierId',
        'ProductId',
        'DatumLevering',
        'Aantal',
        'DatumEerstVolgendeLevering',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    /**
     * Haal alle leveringen op voor een specifiek product, gesorteerd op DatumLevering oplopend.
     * Maakt gebruik van OOP en PDO prepared statement.
     *
     * @param int $productId
     * @return array
     */
    public static function getDeliveriesByProductId(int $productId): array
    {
        $pdo = DB::connection()->getPdo();

        $sql = "SELECT 
                    ppl.Id,
                    ppl.LeverancierId,
                    ppl.ProductId,
                    ppl.DatumLevering,
                    ppl.Aantal,
                    ppl.DatumEerstVolgendeLevering,
                    p.Naam AS ProductNaam
                FROM ProductPerLeverancier ppl
                INNER JOIN Product p ON ppl.ProductId = p.Id
                WHERE ppl.ProductId = :productId
                ORDER BY ppl.DatumLevering ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Haal de eerstvolgende verwachte leverdatum op voor een specifiek product via PDO.
     *
     * @param int $productId
     * @return string|null
     */
    public static function getNextExpectedDeliveryDate(int $productId): ?string
    {
        $pdo = DB::connection()->getPdo();

        $sql = "SELECT DatumEerstVolgendeLevering 
                FROM ProductPerLeverancier 
                WHERE ProductId = :productId 
                  AND DatumEerstVolgendeLevering IS NOT NULL 
                ORDER BY DatumEerstVolgendeLevering ASC 
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_OBJ);
        return $row ? $row->DatumEerstVolgendeLevering : null;
    }

    /**
     * Haal alle verschillende geleverde producten op voor een leverancier,
     * gesorteerd op Aantal in Magazijn aflopend.
     * Maakt gebruik van OOP, PDO en de Stored Procedure sp_GetGeleverdeProductenByLeverancier.
     *
     * @param int $leverancierId
     * @return array
     */
    public static function getGeleverdeProductenByLeverancier(int $leverancierId): array
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_GetGeleverdeProductenByLeverancier(:leverancierId)");
        $stmt->bindParam(':leverancierId', $leverancierId, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $results;
    }

    /**
     * Registreer een nieuwe levering en verhoog de voorraad in het magazijn.
     * Maakt gebruik van OOP, PDO en de Stored Procedure sp_AddProductLevering.
     *
     * @param int $leverancierId
     * @param int $productId
     * @param int $aantal
     * @param string|null $datumEerstVolgende
     * @return bool
     */
    public static function addProductLevering(int $leverancierId, int $productId, int $aantal, ?string $datumEerstVolgende = null): bool
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_AddProductLevering(:leverancierId, :productId, :aantal, :datumEerstVolgende)");
        $stmt->bindParam(':leverancierId', $leverancierId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':aantal', $aantal, PDO::PARAM_INT);
        $stmt->bindParam(':datumEerstVolgende', $datumEerstVolgende);
        $result = $stmt->execute();
        $stmt->closeCursor();

        return (bool)$result;
    }
}
