<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;


class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService
    )
    {
        //
    }




 public function index()
{
    $dashboard = $this->dashboardService->index();
    return view('admin.dashboard.dashboard', $dashboard);
}
}
