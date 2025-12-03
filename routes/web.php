<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\ProfileController;

// Admin
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;

// Doctor
use App\Http\Controllers\Doctor\DoctorDashboardController;
use App\Http\Controllers\Doctor\DoctorAppointmentController;

// Patient
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\Patient\PatientDashboardController;

use App\Services\SmsService;
use App\Models\Doctor;
use App\Models\Appointment;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
})->name('landing');


/*
|--------------------------------------------------------------------------
| Role-Based Dashboard Redirect
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $roleRedirects = [
        'admin'   => 'admin.dashboard',
        'doctor'  => 'doctor.dashboard',
        'patient' => 'patient.dashboard',
    ];

    $userRole = auth()->user()->role;

    if (isset($roleRedirects[$userRole])) {
        return redirect()->route($roleRedirects[$userRole]);
    }

    return abort(403, 'Unauthorized');
})
->middleware(['auth', 'verified'])
->name('dashboard');


/*
|--------------------------------------------------------------------------
| Authenticated Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('departments', DepartmentController::class);
        Route::resource('patients', AdminPatientController::class);

        /*
        |--------------------------------------------------------------------------
        | FIXED — Doctor Schedule Routes MUST come before Route::resource()
        |--------------------------------------------------------------------------
        */

        Route::get('/doctors/{doctor}/schedule', [DoctorController::class, 'schedule'])
            ->name('doctors.schedule');

        Route::post('/doctors/{doctor}/schedule', [DoctorController::class, 'saveSchedule'])
            ->name('doctors.schedule.save');

        /*
        |--------------------------------------------------------------------------
        | Doctor Resource Routes (Placed after schedule routes)
        |--------------------------------------------------------------------------
        */
        Route::resource('doctors', DoctorController::class);

        /*
        |--------------------------------------------------------------------------
        | Appointment Management
        |--------------------------------------------------------------------------
        */
        Route::resource('appointments', AdminAppointmentController::class)
            ->only(['index', 'update']);
    });


/*
|--------------------------------------------------------------------------
| Doctor Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:doctor'])
    ->prefix('doctor')
    ->name('doctor.')
    ->group(function () {

        Route::get('/dashboard', [DoctorDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/appointments', [DoctorAppointmentController::class, 'index'])
            ->name('appointments.index');
    });


/*
|--------------------------------------------------------------------------
| Patient Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:patient'])
    ->prefix('patient')
    ->name('patient.')
    ->group(function () {

        // AJAX: Get booked appointment times
        Route::get('/appointments/booked/{doctorId}/{date}', function ($doctorId, $date) {

            $appointments = Appointment::where('doctor_id', $doctorId)
                ->where('appointment_date', $date)
                ->pluck('appointment_time')
                ->toArray();

            return response()->json($appointments);
        })->name('appointments.booked');

        // Dashboard
        Route::get('/dashboard', [PatientDashboardController::class, 'index'])
            ->name('dashboard');

        // Appointment CRUD
        Route::get('/appointments', [PatientAppointmentController::class, 'index'])
            ->name('appointments.index');

        Route::get('/appointments/create', [PatientAppointmentController::class, 'create'])
            ->name('appointments.create');

        Route::post('/appointments', [PatientAppointmentController::class, 'store'])
            ->name('appointments.store');

        Route::post('/appointments/{appointment}/cancel', [PatientAppointmentController::class, 'cancel'])
            ->name('appointments.cancel');

        /*
        |--------------------------------------------------------------------------
        | Doctor Schedule API (Patient Booking)
        |--------------------------------------------------------------------------
        */
        Route::get('/appointments/schedule/{doctor}', function (Doctor $doctor) {

            $s = $doctor->schedule;

            if (!$s) {
                return response()->json(null);
            }

            return response()->json([
                'days_array'        => $s->days_array,
                'start_time'        => $s->start_time,
                'end_time'          => $s->end_time,
                'start_time_ampm'   => $s->start_time_ampm,
                'end_time_ampm'     => $s->end_time_ampm,
                'max_per_day'       => $s->max_per_day ?? 10,
            ]);
        })->name('appointments.schedule');
    });


/*
|--------------------------------------------------------------------------
| Shared Utility Routes
|--------------------------------------------------------------------------
*/

// Page before booking starts
Route::get('/appointment/start', function () {
    return view('appointment-start');
})->name('appointment.start');

// Fetch doctors by department (AJAX)
Route::get('/doctors-by-department/{id}', 
    [PatientAppointmentController::class, 'doctorsByDepartment']
)->name('doctors.byDepartment');


/*
|--------------------------------------------------------------------------
| Test SMS Route
|--------------------------------------------------------------------------
*/

Route::get('/test-sms', function (SmsService $sms) {
    return $sms->send('09xxxxxxxxx', 'Test SMS from EBMC System!');
});


/*
|--------------------------------------------------------------------------
| Authentication Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
