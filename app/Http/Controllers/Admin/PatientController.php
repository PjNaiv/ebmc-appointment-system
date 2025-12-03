<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function index()
    {
        $patients = User::where('role', 'patient')->paginate(10);

        return view('admin.patients.index', compact('patients'));
    }

    public function create()
    {
        return view('admin.patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'patient',
        ]);

        return redirect()->route('admin.patients.index')
                         ->with('success', 'Patient added successfully.');
    }

    public function edit(User $patient)
    {
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, User $patient)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $patient->id,
        ]);

        $patient->update([
            'name'  => $request->name,
            'email' => $request->email
        ]);

        return redirect()->route('admin.patients.index')
                         ->with('success', 'Patient updated successfully.');
    }

    public function destroy(User $patient)
    {
        $patient->delete();

        return redirect()->route('admin.patients.index')
                         ->with('success', 'Patient deleted successfully.');
    }
}
