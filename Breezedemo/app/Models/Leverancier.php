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
        'ContactId',
        'IsActief',
        'Opmerking',
        'DatumAangemaakt',
        'DatumGewijzigd',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'ContactId', 'Id');
    }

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

    /**
     * Haal leveranciers op voor het wijzigen overzicht met server-side pagination.
     * Maakt gebruik van de Stored Procedure sp_GetLeveranciersOverzichtPagination en PDO.
     *
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public static function getLeveranciersPaginated(int $limit, int $offset): array
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_GetLeveranciersOverzichtPagination(:limit, :offset)");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $results;
    }

    /**
     * Haal het totale aantal leveranciers op t.b.v. pagination berekening.
     * Maakt gebruik van de Stored Procedure sp_GetLeveranciersCount en PDO.
     *
     * @return int
     */
    public static function getLeveranciersCount(): int
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_GetLeveranciersCount()");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $row ? (int)$row->Total : 0;
    }

    /**
     * Haal de volledige details van één leverancier inclusief contactgegevens op.
     * Maakt gebruik van de Stored Procedure sp_GetLeverancierDetailsById en PDO.
     *
     * @param int $id
     * @return object|null
     */
    public static function getLeverancierDetailsById(int $id): ?object
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_GetLeverancierDetailsById(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $result ?: null;
    }

    /**
     * Wijzig zowel de leveranciersgegevens als de contactgegevens in één handeling.
     * Maakt gebruik van de Stored Procedure sp_UpdateLeverancierEnContact en PDO.
     *
     * @param int $id
     * @param string $naam
     * @param string $contactpersoon
     * @param string $leveranciernummer
     * @param string $mobiel
     * @param string $straat
     * @param string $huisnummer
     * @param string $postcode
     * @param string $stad
     * @return bool
     */
    public static function updateLeverancierEnContact(
        int $id,
        string $naam,
        string $contactpersoon,
        string $leveranciernummer,
        string $mobiel,
        string $straat,
        string $huisnummer,
        string $postcode,
        string $stad
    ): bool {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_UpdateLeverancierEnContact(:id, :naam, :contactpersoon, :leveranciernummer, :mobiel, :straat, :huisnummer, :postcode, :stad)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':naam', $naam, PDO::PARAM_STR);
        $stmt->bindParam(':contactpersoon', $contactpersoon, PDO::PARAM_STR);
        $stmt->bindParam(':leveranciernummer', $leveranciernummer, PDO::PARAM_STR);
        $stmt->bindParam(':mobiel', $mobiel, PDO::PARAM_STR);
        $stmt->bindParam(':straat', $straat, PDO::PARAM_STR);
        $stmt->bindParam(':huisnummer', $huisnummer, PDO::PARAM_STR);
        $stmt->bindParam(':postcode', $postcode, PDO::PARAM_STR);
        $stmt->bindParam(':stad', $stad, PDO::PARAM_STR);
        
        $result = $stmt->execute();
        $stmt->closeCursor();

        return (bool)$result;
    }

    /**
     * Haal de leveranciergegevens inclusief optionele adresgegevens op voor een product met allergeen (Opdracht 04).
     * Maakt gebruik van OOP, PDO en sp_GetLeverancierGegevensByProductId.
     *
     * @param int $productId
     * @return object|null
     */
    public static function getLeverancierGegevensByProductId(int $productId): ?object
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("CALL sp_GetLeverancierGegevensByProductId(:productId)");
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();

        return $result ?: null;
    }
}
