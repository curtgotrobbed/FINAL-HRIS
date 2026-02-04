<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\PersonalDetailController;
use App\Http\Controllers\EmploymentDetailController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\IncidentReportController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//

Route::middleware(['auth'])->group(function () {

     // HR / HR Consultant only: Manage employee profiles + details
    Route::middleware(['role:HR,HR_CONSULTANT'])->group(function () {
        Route::resource('employees', EmployeeProfileController::class);
        Route::resource('employees.personal-details', PersonalDetailController::class)->shallow();
        Route::resource('employees.employment-details', EmploymentDetailController::class)->shallow();

        // HR verification-only endpoints
        Route::post('incident-reports/{incidentReport}/verify', [IncidentReportController::class, 'verify'])
            ->name('incident-reports.verify');
        Route::post('onboardings/{onboarding}/verify', [OnboardingController::class, 'verify'])
            ->name('onboardings.verify');
    });

    // Supervisor only: submit incidents, evaluations, schedules
    Route::middleware(['role:SUPERVISOR'])->group(function () {
        Route::post('incident-reports', [IncidentReportController::class, 'store'])->name('incident-reports.store');
        Route::post('evaluations', [EvaluationController::class, 'store'])->name('evaluations.store');
        Route::post('schedules', [ScheduleController::class, 'store'])->name('schedules.store');
    });

    // Shared views (both HR and supervisors can view their relevant data)
    Route::middleware(['role:HR,HR_CONSULTANT,SUPERVISOR'])->group(function () {
        Route::get('incident-reports', [IncidentReportController::class, 'index'])->name('incident-reports.index');
        Route::get('incident-reports/{incidentReport}', [IncidentReportController::class, 'show'])->name('incident-reports.show');

        Route::get('evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
        Route::get('evaluations/{evaluation}', [EvaluationController::class, 'show'])->name('evaluations.show');

        Route::get('onboardings', [OnboardingController::class, 'index'])->name('onboardings.index');
        Route::get('onboardings/{onboarding}', [OnboardingController::class, 'show'])->name('onboardings.show');

        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('schedules', [ScheduleController::class, 'index'])->name('schedules.index');

        // Notifications read/mark as read
        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    });
});

require __DIR__.'/auth.php';
