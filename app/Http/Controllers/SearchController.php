<?php

namespace App\Http\Controllers;

use App\Services\GlobalSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected GlobalSearchService $search;

    public function __construct(GlobalSearchService $search)
    {
        $this->search = $search;
    }

    /**
     * Quick search endpoint for Ctrl+K palette.
     */
    public function quick(Request $request): JsonResponse
    {
        $query = $request->query('q', '');
        $limit = (int) $request->query('limit', 20);
        
        $results = $this->search->search($query, $limit);

        return response()->json([
            'query' => $query,
            'count' => $results->count(),
            'results' => $results,
        ]);
    }
}