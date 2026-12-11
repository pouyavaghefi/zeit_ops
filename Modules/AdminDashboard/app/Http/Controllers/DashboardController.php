<?php

namespace Modules\AdminDashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\AdminDashboard\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    public function index(): View
    {
        return view('admindashboard::index', [
            'statistics' => $this->dashboardService->getStatistics(),
            'traffic' => $this->dashboardService->getTraffic(),
            'recentMessages' => $this->dashboardService->getRecentMessages(),
            'popularPages' => $this->dashboardService->getPopularPages(),
            'recentActivity' => $this->dashboardService->getRecentActivity(),
        ]);
    }
}
