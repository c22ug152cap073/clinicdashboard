<?php

use App\Http\Controllers\AdminPatientController;
use App\Http\Controllers\Auth\StaffLoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientIntakeController;
use App\Http\Controllers\ReceptionPatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AdminStaffController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');


// Verification Routes
Route::post('/verify/send-otp', [VerificationController::class, 'sendOtp'])->name('verify.send-otp');
Route::post('/verify/check-otp', [VerificationController::class, 'verifyOtp'])->name('verify.check-otp');

// (Removed verify.page)


Route::prefix('login')->group(function (): void {
    Route::get('/admin', [StaffLoginController::class, 'showAdminLogin'])->name('login.admin');
    Route::post('/admin', [StaffLoginController::class, 'loginAdmin'])->name('login.admin.submit');

    Route::get('/staff', [StaffLoginController::class, 'showStaffLogin'])->name('login.staff');
    Route::post('/staff', [StaffLoginController::class, 'loginStaff'])->name('login.staff.submit');

    // Backward compatibility or legacy redirects if needed (optional)
    Route::get('/doctor', fn() => redirect()->route('login.staff'));
    Route::get('/receptionist', fn() => redirect()->route('login.staff'));
});

Route::get('/patient-intake', [PatientIntakeController::class, 'create'])->name('patients.create');
Route::post('/patient-intake', [PatientIntakeController::class, 'store'])->name('patients.store');

Route::middleware('auth')->group(function (): void {

    Route::post('/logout', [StaffLoginController::class, 'logout'])->name('logout');

    // 🔥 DASHBOARDS

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware(['staff:admin'])
        ->name('admin.dashboard');

    Route::get('/doctor/dashboard', [DashboardController::class, 'doctor'])
        ->middleware(['staff:admin|doctor'])
        ->name('doctor.dashboard');

    Route::get('/receptionist/dashboard', [DashboardController::class, 'receptionist'])
        ->middleware(['staff:admin|receptionist'])
        ->name('receptionist.dashboard');

    Route::get('/receptionist/export-online-excel', [DashboardController::class, 'exportOnlineBookingsExcel'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.export.online.excel');

    Route::get('/receptionist/export-online-pdf', [DashboardController::class, 'exportOnlineBookingsPdf'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.export.online.pdf');


    Route::get('/receptionist/patient/lookup/{id}', [ReceptionPatientController::class, 'lookup'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.patient.lookup');

    Route::post('/receptionist/patient', [ReceptionPatientController::class, 'store'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.patient.store');

    Route::get('/receptionist/doctors', [ReceptionPatientController::class, 'doctorsIndex'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.doctors.index');

    Route::get('/receptionist/doctors/export-excel', [ReceptionPatientController::class, 'exportDoctorsExcel'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.doctors.export.excel');

    Route::get('/receptionist/doctors/export-pdf', [ReceptionPatientController::class, 'exportDoctorsPdf'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.doctors.export.pdf');

    Route::post('/receptionist/doctors/toggle', [ReceptionPatientController::class, 'toggleAvailability'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.doctors.toggle');

    Route::post('/receptionist/doctors/store', [ReceptionPatientController::class, 'storeDoctor'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.doctors.store');

    Route::get('/receptionist/check-new', [ReceptionPatientController::class, 'checkNewAppointments'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.check-new');

    Route::post('/receptionist/cancel-online/{id}', [ReceptionPatientController::class, 'cancelOnlineBooking'])
        ->middleware('staff:admin|receptionist')
        ->name('receptionist.cancel-online');



    Route::get('/patients', [DashboardController::class, 'patientsIndex'])
        ->middleware('staff:admin|doctor|receptionist')
        ->name('patients.index');


    // ✅ DOCTOR ROUTES

    Route::get('/doctor/patients', [DoctorController::class, 'index'])
        ->middleware('staff:admin|doctor')
        ->name('doctor.patients');

    Route::get('/doctor/export-excel', [DoctorController::class, 'exportExcel'])
        ->middleware('staff:admin|doctor')
        ->name('doctor.patients.export.excel');

    Route::get('/doctor/export-pdf', [DoctorController::class, 'exportPdf'])
        ->middleware('staff:admin|doctor')
        ->name('doctor.patients.export.pdf');

    Route::get('/doctor/patient/{id}', [DoctorController::class, 'show'])
        ->middleware('staff:admin|doctor')
        ->name('doctor.patient.show');

    Route::post('/doctor/patient/update/{id}', [DoctorController::class, 'update'])
        ->middleware('staff:admin|doctor')
        ->name('doctor.patient.update');

    Route::get('/doctor/patient/{id}/report', [DoctorController::class, 'report'])
        ->middleware('staff:admin|doctor')
        ->name('doctor.patient.report');

    Route::get('/doctor/patient/{id}/download-zip', [DoctorController::class, 'downloadZip'])
        ->middleware('staff:admin|doctor')
        ->name('doctor.patient.download-zip');


    // ── ADMIN / DOCTOR / RECEPTION PATIENT MANAGEMENT

    Route::prefix('admin/patients')->middleware('staff:admin|doctor|receptionist')->group(function () {
        Route::get('/',           [AdminPatientController::class, 'index'])->name('admin.patients.index');
        Route::get('/booked',     [AdminPatientController::class, 'booked'])->name('admin.patients.booked');
        Route::get('/export-excel',[AdminPatientController::class, 'exportExcel'])->name('admin.patients.export.excel');
        Route::get('/export-pdf',  [AdminPatientController::class, 'exportPdf'])->name('admin.patients.export.pdf');
        Route::get('/{id}/edit',  [AdminPatientController::class, 'edit'])->name('admin.patients.edit');
        Route::put('/{id}',       [AdminPatientController::class, 'update'])->name('admin.patients.update');
        // Route::delete('/{id}',    [AdminPatientController::class, 'destroy'])->name('admin.patients.destroy');
        Route::get('/{id}/report',[AdminPatientController::class, 'report'])->name('admin.patients.report');
    });


    // ── ADMIN STAFF MANAGEMENT

    Route::prefix('admin/staff')->middleware('staff:admin')->group(function () {
        Route::get('/',      [AdminStaffController::class, 'index'])->name('admin.staff.index');
        Route::get('/export-excel', [AdminStaffController::class, 'exportExcel'])->name('admin.staff.export.excel');
        Route::get('/export-pdf', [AdminStaffController::class, 'exportPdf'])->name('admin.staff.export.pdf');
        Route::post('/',     [AdminStaffController::class, 'store'])->name('admin.staff.store');
        Route::put('/{id}',  [AdminStaffController::class, 'update'])->name('admin.staff.update');
        Route::delete('/{id}', [AdminStaffController::class, 'destroy'])->name('admin.staff.destroy');
    });


    // ── ADMIN SETTINGS

    Route::prefix('admin/settings')->middleware('staff:admin')->group(function () {
        Route::get('/',  [\App\Http\Controllers\AdminSettingsController::class, 'index'])->name('admin.settings.index');
        Route::post('/', [\App\Http\Controllers\AdminSettingsController::class, 'update'])->name('admin.settings.update');
    });

    Route::prefix('admin/branches')->middleware('staff:admin')->group(function () {
        Route::get('/',       [\App\Http\Controllers\AdminBranchController::class, 'index'])->name('admin.branches.index');
        Route::post('/',      [\App\Http\Controllers\AdminBranchController::class, 'store'])->name('admin.branches.store');
        Route::put('/{branch}', [\App\Http\Controllers\AdminBranchController::class, 'update'])->name('admin.branches.update');
        Route::delete('/{branch}', [\App\Http\Controllers\AdminBranchController::class, 'destroy'])->name('admin.branches.destroy');
    });

});