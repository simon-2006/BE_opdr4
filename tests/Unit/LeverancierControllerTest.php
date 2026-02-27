<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Illuminate\Support\Facades\DB;

class LeverancierControllerTest extends TestCase
{
    public function test_leverancier_overzicht_sp()
    {
        $pdo = DB::getPdo();
        $stmt = $pdo->prepare('CALL sp_GetLeveranciers(4, 0)');
        $stmt->execute();
        $result = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
    }

    public function test_leverancier_details_sp()
    {
        $pdo = DB::getPdo();
        $stmt = $pdo->prepare('CALL sp_GetLeverancierById(1)');
        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        $this->assertIsArray($result);
        $this->assertArrayHasKey('Naam', $result);
    }
}
