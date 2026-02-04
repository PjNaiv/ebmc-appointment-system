<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with(['user', 'department', 'schedule'])
            ->join('users', 'doctors.user_id', '=', 'users.id')
            ->orderBy('users.name')
            ->select('doctors.*')
            ->get();

        return view('admin.doctors.index', compact('doctors'));
    }


    public function create()
    {
        $departments = Department::orderBy('name')->get();
        return view('admin.doctors.create', compact('departments'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'phone_number'  => 'nullable|string|max:20',
            'password'      => 'required|string|min:6|confirmed',
            'department_id' => 'nullable|exists:departments,id',
            'specialization'=> 'nullable|string|max:255',
        ]);

        // Create user
        $user = User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'role'         => 'doctor',
            'password'     => Hash::make($request->password),
        ]);

        // Create doctor entry
        $doctor = Doctor::create([
            'user_id'       => $user->id,
            'department_id' => $request->department_id,
            'specialization'=> $request->specialization,
        ]);

        // 🔥 Redirect immediately to schedule setup
        return redirect()
            ->route('admin.doctors.schedule', $doctor->id)
            ->with('success', 'Doctor created successfully. Please set the doctor’s schedule.');
    }


    public function edit(Doctor $doctor)
    {
        $doctor->load('user', 'department', 'schedule');
        $departments = Department::orderBy('name')->get();

        return view('admin.doctors.edit', compact('doctor', 'departments'));
    }


    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $doctor->user_id,
            'phone_number'  => 'nullable|string|max:20',
            'password'      => 'nullable|string|min:6|confirmed',
            'department_id' => 'nullable|exists:departments,id',
            'specialization'=> 'nullable|string|max:255',
        ]);

        // Update user
        $user = $doctor->user;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Update doctor
        $doctor->update([
            'department_id' => $request->department_id,
            'specialization'=> $request->specialization,
        ]);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor updated successfully.');
    }


    public function destroy(Doctor $doctor)
    {
        $user = $doctor->user;

        $doctor->delete();
        if ($user && $user->role === 'doctor') {
            $user->delete();
        }

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor deleted successfully.');
    }


    // 🔥 SCHEDULE MANAGEMENT
    public function schedule(Doctor $doctor)
    {
        $schedule = $doctor->schedule;
        $scheduleDays = $schedule ? explode(',', $schedule->days) : [];

        return view('admin.doctors.schedule', compact('doctor', 'schedule', 'scheduleDays'));
    }


    public function saveSchedule(Request $request, Doctor $doctor)
{
    $data = $request->validate([
        'days'          => 'required|array',
        'start_time'    => 'required',
        'end_time'      => 'required',
        'slot_duration' => 'required|integer|in:10,15,20,30,60', // ✅ ADDED
        'max_per_day'   => 'required|integer|min:1',
    ]);

    // Convert "08:00" to "08:00:00"
    $start = $data['start_time'] . ':00';
    $end   = $data['end_time'] . ':00';

    // Validate logic: end time must be after start time
    if (strtotime($end) <= strtotime($start)) {
        return back()->withErrors(['end_time' => 'End time must be later than start time.']);
    }

    $doctor->schedule()->updateOrCreate(
        [],
        [
            'days'          => implode(',', $data['days']),
            'start_time'    => $start,
            'end_time'      => $end,
            'slot_duration' => (int) $data['slot_duration'], // ✅ ADDED
            'max_per_day'   => $data['max_per_day'],
        ]
    );

    return back()->with('success', 'Schedule updated successfully.');
}

}
