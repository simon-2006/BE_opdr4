<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDO;
use PDOException;

class LeverancierController extends Controller
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = DB::getPdo();
    }

    
    public function index(Request $request)
    {
        $perPage = 4;
        $page = max(1, (int)$request->get('page', 1));
        $offset = ($page - 1) * $perPage;

        $stmt = $this->pdo->prepare("CALL sp_GetLeveranciers(:limit, :offset)");
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $leveranciers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        $total = $this->pdo->query("SELECT COUNT(*) FROM Leverancier")->fetchColumn();
        $totalPages = ceil($total / $perPage);

        return view('leveranciers.index', compact('leveranciers', 'page', 'totalPages'));
    }

    
    public function show(int $id)
    {
        $stmt = $this->pdo->prepare("CALL sp_GetLeverancierById(:id)");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $leverancier = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return view('leveranciers.show', compact('leverancier'));
    }

    
    public function edit(int $id)
    {
        $stmt = $this->pdo->prepare("CALL sp_GetLeverancierById(:id)");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $leverancier = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return view('leveranciers.edit', compact('leverancier'));
    }


    public function update(Request $request, int $id)
    {
        $request->validate([
            'naam' => 'required|string',
            'contactpersoon' => 'required|string',
            'leveranciernummer' => 'required|string',
            'mobiel' => 'required|string',
            'straat' => 'required|string',
            'huisnummer' => 'required|string',
            'postcode' => 'required|string',
            'stad' => 'required|string',
        ]);

        try {
            $stmt = $this->pdo->prepare("CALL sp_update_leverancier(:id, :naam, :contactpersoon, :leveranciernummer, :mobiel, :straat, :huisnummer, :postcode, :stad)");
            $stmt->execute([
                'id' => $id,
                'naam' => $request->naam,
                'contactpersoon' => $request->contactpersoon,
                'leveranciernummer' => $request->leveranciernummer,
                'mobiel' => $request->mobiel,
                'straat' => $request->straat,
                'huisnummer' => $request->huisnummer,
                'postcode' => $request->postcode,
                'stad' => $request->stad,
            ]);
            $stmt->closeCursor();

            $rowCount = $stmt->rowCount();
            if ($rowCount === 0) {
                return redirect("/leveranciers/$id")
                    ->with('info', 'Er zijn geen wijzigingen doorgevoerd.');
            }

            return redirect("/leveranciers/$id")
                ->with('success', 'De wijzigingen zijn doorgevoerd');

        } catch (PDOException $e) {
            return redirect("/leveranciers/$id")
                ->with('error', 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens');
        }
    }
}
