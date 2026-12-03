<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    public function locations(CatalogService $catalog): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $catalog->getLocations()]);
    }
}
