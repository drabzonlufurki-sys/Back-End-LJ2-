<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use PDO;

class Product extends Model
{
    use HasFactory;

    protected $table = 'Product';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Naam',
        'Barcode',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    /**
     * Haal een product op via zijn unieke Id d.m.v. PDO prepared statement.
     *
     * @param int $id
     * @return object|null
     */
    public static function getProductById(int $id): ?object
    {
        $pdo = DB::connection()->getPdo();

        $sql = "SELECT Id, Naam, Barcode, IsActief, Opmerking, DatumAangemaakt, DatumGewijzigd 
                FROM Product 
                WHERE Id = :id 
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_OBJ);
        return $result ?: null;
    }

    /**
     * Controleer of een product actief is conform het systeemveld IsActief.
     *
     * @param int $id
     * @return bool
     */
    public static function isProductActief(int $id): bool
    {
        $product = self::getProductById($id);
        if (!$product) {
            return false;
        }

        if (is_numeric($product->IsActief)) {
            return (int)$product->IsActief === 1;
        }

        return $product->IsActief === "\x01" || $product->IsActief === "1" || ord((string)$product->IsActief) === 1;
    }

    public function magazijn()
    {
        return $this->hasOne(Magazijn::class, 'ProductId', 'Id');
    }

    public function leveringen()
    {
        return $this->hasMany(ProductPerLeverancier::class, 'ProductId', 'Id');
    }

    public function allergenen()
    {
        return $this->belongsToMany(Allergeen::class, 'ProductPerAllergeen', 'ProductId', 'AllergeenId');
    }
}
