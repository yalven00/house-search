<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\HouseSearchService;
use Illuminate\Http\Request;

class HouseController extends Controller
{
    protected $houseSearchService;

    public function __construct(HouseSearchService $houseSearchService)
    {
        $this->houseSearchService = $houseSearchService;
    }

    public function search(Request $request)
    {
        $houses = $this->houseSearchService->search($request->all());
        
        return response()->json([
            'data' => $houses,
            'meta' => [
                'total' => $houses->count()
            ]
        ]);
    }
}