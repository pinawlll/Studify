<?php

namespace App\Http\Controllers;

use App\Services\GlobalSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(private readonly GlobalSearchService $search) {}

    /**
     * Endpoint pencarian cepat lintas modul (Ctrl+K) terisolasi per user.
     */
    public function quick(Request $request): JsonResponse
    {
        $query = (string) $request->query('q', '');
        $limit = (int) $request->query('limit', 5);

        $data = $this->search->searchForUser($request->user(), $query, $limit);

        return response()->json([
            'query' => $query,
            'count' => $data['results']->count(),
            'results' => $data['results']->values(),
            'grouped' => $data['grouped'],
        ]);
    }
}
