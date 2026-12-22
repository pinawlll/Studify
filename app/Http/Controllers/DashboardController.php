<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard ringkasan akademik pengguna yang sedang login.
     */
    public function index(Request $request, DashboardService $dashboardService): View
    {
        $user = $request->user();
        $summary = $dashboardService->getSummaryForUser($user);

        return view('dashboard.index', [
            'user' => $user,
            ...$summary,
        ]);
    }
}
