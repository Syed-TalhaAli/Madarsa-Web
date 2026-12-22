<?php

use App\Http\Controllers\Admin\FeeVoucherController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\CourseController;

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'ur'], true)) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/donate', 'donate')->name('donate');

Route::get('/admissions/apply', [AdmissionController::class, 'create'])->name('admissions.create');
Route::post('/admissions/apply', [AdmissionController::class, 'store'])->name('admissions.store');
Route::get('/admissions/status', [AdmissionController::class, 'status'])->name('admissions.status');

    Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/students', [StudentController::class, 'index'])->name('admin.students.index');
    Route::post('/admin/admissions/{admission}/enroll', [StudentController::class, 'enrollFromAdmission'])->name('admin.admissions.enroll');
    Route::patch('/admin/students/{student}/status', [StudentController::class, 'updateStatus'])->name('admin.students.status');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/admin/admissions/{admission}', [DashboardController::class, 'updateAdmission'])->name('admin.admissions.update');
    Route::put('/admin/prayer-times', [DashboardController::class, 'updatePrayerTimes'])->name('admin.prayers.update');
    Route::post('/admin/announcements', [DashboardController::class, 'storeAnnouncement'])->name('admin.announcements.store');
    Route::delete('/admin/announcements/{announcement}', [DashboardController::class, 'destroyAnnouncement'])->name('admin.announcements.destroy');
    Route::get('/admin/attendance', [AttendanceController::class, 'index'])->name('admin.attendance.index');
    Route::post('/admin/attendance', [AttendanceController::class, 'store'])->name('admin.attendance.store');
    Route::get('/admin/fees', [FeeVoucherController::class, 'index'])->name('admin.fees.index');
    Route::post('/admin/fees/generate', [FeeVoucherController::class, 'generate'])->name('admin.fees.generate');
    Route::patch('/admin/fees/{voucher}/paid', [FeeVoucherController::class, 'markPaid'])->name('admin.fees.paid');
    Route::patch('/admin/fees/{voucher}/unpaid', [FeeVoucherController::class, 'markUnpaid'])->name('admin.fees.unpaid');
    Route::get('/portal', [PortalController::class, 'index'])->name('portal.index');
    Route::get('/portal/institutions', [PortalController::class, 'listInstitutions'])->name('portal.list');
    Route::post('/portal/applications', [PortalController::class, 'storeApplication'])->name('portal.store');
    Route::post('/portal/institutions/{id}/status', [PortalController::class, 'updateStatus'])->name('portal.status');
    
    // Course Management
    Route::post('/admin/courses', [DashboardController::class, 'storeCourse'])->name('admin.courses.store');
    Route::patch('/admin/courses/{course}/toggle', [DashboardController::class, 'toggleCourse'])->name('admin.courses.toggle');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin/attendance/export', [AttendanceController::class, 'exportCsv'])->name('admin.attendance.export');
    Route::post('/admissions/status', [AdmissionController::class, 'lookupStatus'])->name('admissions.status.lookup');

    Route::put('/admin/courses/{course}', [CourseController::class, 'update'])->name('admin.courses.update');

    Route::delete('/admin/courses/{course}', [CourseController::class, 'destroy'])->name('admin.courses.destroy');
});

require __DIR__.'/auth.php';