<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use PDO;

class Magazijn extends Model
{
    use HasFactory;

    protected $table = 'Magazijn';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'ProductId',
        'VerpakkingsEenheid',
        'AantalAanwezig',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    /**
     * Haal alle producten in het magazijn op, gesorteerd op Barcode oplopend.
     * Maakt expliciet gebruik van OOP en PDO prepared statements conform de opdrachtvereisten.
     *
     * @return array
     */
    public static function getAllWithProductDetails(): array
    {
        $pdo = DB::connection()->getPdo();

        $sql = "SELECT 
                    m.Id AS MagazijnId,
                    m.ProductId,
                    m.VerpakkingsEenheid,
                    m.AantalAanwezig,
                    p.Naam AS ProductNaam,
                    p.Barcode
                FROM Magazijn m
                INNER JOIN Product p ON m.ProductId = p.Id
                WHERE m.IsActief = 1 AND p.IsActief = 1
                ORDER BY p.Barcode ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Haal magazijnvoorraad op voor een specifiek product via PDO.
     *
     * @param int $productId
     * @return object|null
     */
    public static function getByProductId(int $productId): ?object
    {
        $pdo = DB::connection()->getPdo();

        $sql = "SELECT 
                    m.Id AS MagazijnId,
                    m.ProductId,
                    m.VerpakkingsEenheid,
                    m.AantalAanwezig,
                    p.Naam AS ProductNaam,
                    p.Barcode
                FROM Magazijn m
                INNER JOIN Product p ON m.ProductId = p.Id
                WHERE m.ProductId = :productId
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return $result ?: null;
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'ProductId', 'Id');
    }
}
