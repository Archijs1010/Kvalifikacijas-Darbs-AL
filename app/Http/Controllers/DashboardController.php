<?php

namespace App\Http\Controllers;

use App\Models\ApiRequest;
use App\Models\Sale;
use App\Models\TrackedSkin;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'totalSkins' => TrackedSkin::count(),
            'totalSales' => Sale::count(),
            'apiUsage' => ApiRequest::usage(),
            'recentApiRequests' => ApiRequest::query()->orderByDesc('requested_at')->limit(10)->get(),
        ]);
    }
}
