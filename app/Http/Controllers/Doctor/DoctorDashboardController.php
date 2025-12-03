<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Services\DoctorService;

class DoctorDashboardController extends Controller
{
    public function index(DoctorService $service)
    {
        return view('doctor.dashboard', $service->dashboard());
    }
}
