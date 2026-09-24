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
}
