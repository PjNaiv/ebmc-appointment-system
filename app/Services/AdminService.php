<?php

namespace App\Services;

use App\Models\User;
use App\Models\Appointment;
use App\Models\Department;
use Carbon\Carbon;

class AdminService
{
    public function dashboard()
    {
        $today = Carbon::today();

        /* ---------------------------------------------------
         * 1. MONTHLY APPOINTMENTS (12 months, no missing keys)
         * --------------------------------------------------- */
        $rawMonthly = Appointment::selectRaw("COUNT(*) as total, MONTH(appointment_date) as month")
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Fill months 1–12 even if empty
        $monthly = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthly[Carbon::create()->month($i)->format('F')] = $rawMonthly[$i] ?? 0;
        }

        /* ---------------------------------------------------
         * 2. APPOINTMENTS BY DEPARTMENT (use names, not IDs)
         * --------------------------------------------------- */
        $rawDeptCounts = Appointment::selectRaw("COUNT(*) as total, department_id")
            ->groupBy('department_id')
            ->pluck('total', 'department_id')
            ->toArray();

        $deptCounts = [];
        foreach ($rawDeptCounts as $deptId => $count) {
            $department = Department::find($deptId);
            if ($department) {
                $deptCounts[$department->name] = $count;
            }
        }

        /* ---------------------------------------------------
         * 3. STATUS DISTRIBUTION (always include all statuses)
         * --------------------------------------------------- */
        $rawStatus = Appointment::selectRaw("COUNT(*) as total, status")
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $statusCounts = [
            'pending' => $rawStatus['pending'] ?? 0,
            'approved' => $rawStatus['approved'] ?? 0,
            'completed' => $rawStatus['completed'] ?? 0,
            'cancelled' => $rawStatus['cancelled'] ?? 0,
        ];

        /* ---------------------------------------------------
         * 4. RECENT APPOINTMENTS (fix missing names + format)
         * --------------------------------------------------- */
        $recentAppointments = Appointment::with([
                'patient.user',
                'doctor.user',
                'department'
            ])
            ->orderBy('appointment_date', 'DESC')
            ->orderBy('appointment_time', 'DESC')
            ->take(10)
            ->get()
            ->map(function ($a) {
                return [
                    'patient_name'   => $a->patient->user->name ?? 'N/A',
                    'doctor_name'    => $a->doctor->user->name ?? 'N/A',
                    'department'     => $a->department->name ?? 'N/A',
                    'status'         => $a->status,
                    'date'           => Carbon::parse($a->appointment_date)->format('M d, Y'),
                    'time'           => Carbon::parse($a->appointment_time)->format('h:i A'),
                ];
            });

        return [
            'totalDoctors'      => User::where('role', 'doctor')->count(),
            'totalPatients'     => User::where('role', 'patient')->count(),
            'departments'       => Department::count(),
            'todayAppointments' => Appointment::whereDate('appointment_date', $today)->count(),

            'monthlyAppointments'         => $monthly,
            'departmentAppointmentCounts' => $deptCounts,
            'statusDistribution'          => $statusCounts,
            'recentAppointments'          => $recentAppointments,

            'logs' => [
                'Dashboard accessed at ' . now()->format('Y-m-d H:i:s'),
            ]
        ];
    }
}
