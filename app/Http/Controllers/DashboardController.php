<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard ringkasan akademik.
     * Placeholder Fase 2 — logika agregasi penuh diimplementasikan pada Fase 8 (FR-03).
     */
    public function index(Request $request): \Illuminate\View\View
    {
        return view('dashboard.index', ['user' => $request->user()]);
    }
}