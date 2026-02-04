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

// Notifications
use App\Http\Controllers\NotificationController;

use App\Services\SmsService;
use App\Models\Doctor;

/*
|--------------------------------------------------------------------------
| Public Landing Page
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
| Authenticated Profile + Notifications Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/mark-all', [NotificationController::class, 'markAll'])
        ->name('notifications.markAll');

    Route::post('/notifications/{id}/mark', [NotificationController::class, 'mark'])
        ->name('notifications.mark');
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

        // Doctor Scheduling Routes (must be before resource)
        Route::get('/doctors/{doctor}/schedule', [DoctorController::class, 'schedule'])
            ->name('doctors.schedule');

        Route::post('/doctors/{doctor}/schedule', [DoctorController::class, 'saveSchedule'])
            ->name('doctors.schedule.save');

        // Doctor CRUD
        Route::resource('doctors', DoctorController::class);

        // Appointment Management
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

        // FullCalendar API
        Route::get('/appointments/calendar/data', 
            [DoctorAppointmentController::class, 'calendarData']
        )->name('appointments.calendar.data');

        Route::get('/appointment/{appointment}/details',
            [DoctorAppointmentController::class, 'appointmentDetails']
        )->name('appointments.details');

        Route::post('/appointment/{appointment}/notes',
            [DoctorAppointmentController::class, 'saveNotes']
        )->name('appointments.notes.save');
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

        // Booked times (controller method: filters statuses + normalizes time)
        Route::get('/appointments/booked/{doctorId}/{date}', 
            [PatientAppointmentController::class, 'bookedTimes']
        )->name('appointments.booked');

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

        // ✅ FIX: Doctor Schedule API moved to controller (removed closure)
        Route::get('/appointments/schedule/{doctor}', 
            [PatientAppointmentController::class, 'doctorSchedule']
        )->name('appointments.schedule');
    });


/*
|--------------------------------------------------------------------------
| Shared Utility Routes
|--------------------------------------------------------------------------
*/
Route::get('/appointment/start', function () {
    return view('appointment-start');
})->name('appointment.start');

Route::get('/doctors-by-department/{id}', 
    [PatientAppointmentController::class, 'doctorsByDepartment']
)->name('doctors.byDepartment');


/*
|--------------------------------------------------------------------------
| Test SMS (Admin only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->get('/test-sms', function (SmsService $sms) {
    return $sms->send('09xxxxxxxxx', 'Test SMS from EBMC System!');
})->name('test.sms');


/*
|--------------------------------------------------------------------------
| Laravel Breeze Auth
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
