<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminService;

class AdminDashboardController extends Controller
{
    public function index(AdminService $service)
    {
        return view('admin.dashboard', $service->dashboard());
    }
}
