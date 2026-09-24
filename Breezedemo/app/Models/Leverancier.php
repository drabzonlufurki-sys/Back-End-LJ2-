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
}
