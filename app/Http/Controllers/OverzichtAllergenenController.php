<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class OverzichtAllergenenController extends Controller
{
    /**
     * Display the overview of products with allergens.
     */
    public function index(Request $request)
    {
        $allergeenId = $request->get('allergeen');

        // Get all allergens for the dropdown
        $allergenen = DB::select('SELECT Id, Naam FROM Allergeen WHERE IsActief = 1 ORDER BY Naam');

        // Get products with allergens, filtered if allergeenId is set
        $productsRaw = DB::select('CALL sp_GetProductsWithAllergens(?)', [$allergeenId]);

        // Paginate the results, 4 per page
        $perPage = 4;
        $currentPage = $request->get('page', 1);
        $productsCollection = collect($productsRaw);
        $total = $productsCollection->count();
        $products = new LengthAwarePaginator(
            $productsCollection->forPage($currentPage, $perPage),
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'pageName' => 'page']
        );
        $products->appends($request->query());

        return view('overzicht-allergenen.index', [
            'title' => 'Overzicht Allergenen',
            'products' => $products,
            'allergenen' => $allergenen,
            'selectedAllergeen' => $allergeenId
        ]);
    }

    /**
     * Show supplier info for a product.
     */
    public function showLeverancier($productId)
    {
        $leverancier = DB::select('CALL sp_GetLeverancierInfo(?)', [$productId]);

        if (empty($leverancier)) {
            return view('overzicht-allergenen.leverancier', [
                'title' => 'Overzicht leverancier gegevens',
                'leverancier' => null,
                'productId' => $productId
            ]);
        }

        return view('overzicht-allergenen.leverancier', [
            'title' => 'Overzicht leverancier gegevens',
            'leverancier' => $leverancier[0],
            'productId' => $productId
        ]);
    }
}