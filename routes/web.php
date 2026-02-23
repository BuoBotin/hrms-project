<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\EmployeeAssetController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\AppraisalController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employees
    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/', [EmployeeController::class, 'index'])->name('index');
        Route::get('/create', [EmployeeController::class, 'create'])->name('create');
        Route::post('/', [EmployeeController::class, 'store'])->name('store');
        Route::get('/{employee}', [EmployeeController::class, 'show'])->name('show');
        Route::get('/{employee}/edit', [EmployeeController::class, 'edit'])->name('edit');
        Route::put('/{employee}', [EmployeeController::class, 'update'])->name('update');
        Route::delete('/{employee}', [EmployeeController::class, 'destroy'])->name('destroy');
        Route::get('/profile/me', [EmployeeController::class, 'profile'])->name('profile');
        
        // Export routes
        Route::get('/export/excel', [EmployeeController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/csv', [EmployeeController::class, 'exportCsv'])->name('export.csv');
        Route::get('/export/pdf', [EmployeeController::class, 'exportPdf'])->name('export.pdf');
        
        // Employee Documents
        Route::prefix('{employee}/documents')->name('documents.')->group(function () {
            Route::get('/', [EmployeeDocumentController::class, 'index'])->name('index');
            Route::get('/create', [EmployeeDocumentController::class, 'create'])->name('create');
            Route::post('/', [EmployeeDocumentController::class, 'store'])->name('store');
            Route::get('/{document}', [EmployeeDocumentController::class, 'show'])->name('show');
            Route::delete('/{document}', [EmployeeDocumentController::class, 'destroy'])->name('destroy');
        });
        
        // Employee Assets
        Route::prefix('{employee}/assets')->name('assets.')->group(function () {
            Route::get('/', [EmployeeAssetController::class, 'index'])->name('index');
            Route::get('/create', [EmployeeAssetController::class, 'create'])->name('create');
            Route::post('/', [EmployeeAssetController::class, 'store'])->name('store');
            Route::post('/{asset}/return', [EmployeeAssetController::class, 'returnAsset'])->name('return');
            Route::delete('/{asset}', [EmployeeAssetController::class, 'destroy'])->name('destroy');
        });
    });

    // Leave Requests
    Route::prefix('leaves')->name('leaves.')->group(function () {
        Route::get('/', [LeaveRequestController::class, 'index'])->name('index');
        Route::get('/approval', [LeaveRequestController::class, 'approval'])->name('approval');
        Route::get('/my-requests', [LeaveRequestController::class, 'myRequests'])->name('my-requests');
        Route::get('/create', [LeaveRequestController::class, 'create'])->name('create');
        Route::post('/', [LeaveRequestController::class, 'store'])->name('store');
        Route::get('/{leaveRequest}', [LeaveRequestController::class, 'show'])->name('show');
        Route::post('/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])->name('approve');
        Route::post('/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])->name('reject');
        Route::post('/{leaveRequest}/cancel', [LeaveRequestController::class, 'cancel'])->name('cancel');
        Route::delete('/{leaveRequest}', [LeaveRequestController::class, 'destroy'])->name('destroy');
        
        // Export routes
        Route::get('/export/excel', [LeaveRequestController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/csv', [LeaveRequestController::class, 'exportCsv'])->name('export.csv');
        Route::get('/export/pdf', [LeaveRequestController::class, 'exportPdf'])->name('export.pdf');
    });

    // Attendance
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/clock', [AttendanceController::class, 'clock'])->name('clock');
        Route::get('/calendar', [AttendanceController::class, 'calendar'])->name('calendar');
        Route::post('/clock-in', [AttendanceController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [AttendanceController::class, 'clockOut'])->name('clock-out');
        Route::put('/{attendance}', [AttendanceController::class, 'update'])->name('update');
        Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('destroy');
    });

    // Payroll
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/', [PayrollController::class, 'index'])->name('index');
        Route::get('/my-payslips', [PayrollController::class, 'myPayslips'])->name('my-payslips');
        Route::get('/create', [PayrollController::class, 'create'])->name('create');
        Route::post('/', [PayrollController::class, 'store'])->name('store');
        Route::get('/{payroll}', [PayrollController::class, 'show'])->name('show');
        Route::post('/{payroll}/process', [PayrollController::class, 'process'])->name('process');
        Route::post('/{payroll}/mark-paid', [PayrollController::class, 'markAsPaid'])->name('mark-paid');
        Route::put('/{payroll}', [PayrollController::class, 'update'])->name('update');
        Route::delete('/{payroll}', [PayrollController::class, 'destroy'])->name('destroy');
        Route::get('/{payroll}/download', [PayrollController::class, 'downloadPayslip'])->name('download');
        
        // Export routes
        Route::get('/export/excel', [PayrollController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/csv', [PayrollController::class, 'exportCsv'])->name('export.csv');
        Route::get('/export/pdf', [PayrollController::class, 'exportPdf'])->name('export.pdf');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/employees', [ReportController::class, 'employeeReport'])->name('employees');
        Route::get('/leaves', [ReportController::class, 'leaveReport'])->name('leaves');
        Route::get('/payroll', [ReportController::class, 'payrollReport'])->name('payroll');
    });

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/company', [SettingController::class, 'company'])->name('company');
        Route::post('/company', [SettingController::class, 'updateCompany'])->name('company.update');
        
        Route::get('/leave-types', [SettingController::class, 'leaveTypes'])->name('leave-types');
        Route::post('/leave-types', [SettingController::class, 'storeLeaveType'])->name('leave-types.store');
        Route::put('/leave-types/{leaveType}', [SettingController::class, 'updateLeaveType'])->name('leave-types.update');
        Route::delete('/leave-types/{leaveType}', [SettingController::class, 'destroyLeaveType'])->name('leave-types.destroy');
        
        Route::get('/holidays', [SettingController::class, 'holidays'])->name('holidays');
        Route::post('/holidays', [SettingController::class, 'storeHoliday'])->name('holidays.store');
        Route::put('/holidays/{holiday}', [SettingController::class, 'updateHoliday'])->name('holidays.update');
        Route::delete('/holidays/{holiday}', [SettingController::class, 'destroyHoliday'])->name('holidays.destroy');
        
        Route::get('/departments', [SettingController::class, 'departments'])->name('departments');
        Route::post('/departments', [SettingController::class, 'storeDepartment'])->name('departments.store');
        Route::put('/departments/{department}', [SettingController::class, 'updateDepartment'])->name('departments.update');
        Route::delete('/departments/{department}', [SettingController::class, 'destroyDepartment'])->name('departments.destroy');
    });

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('mark-as-read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::get('/recent', [NotificationController::class, 'recent'])->name('recent');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
    });

    // Performance Management
    Route::prefix('performance')->name('performance.')->group(function () {
        Route::resource('goals', GoalController::class);
        Route::resource('appraisals', AppraisalController::class);
        Route::post('appraisals/{appraisal}/submit', [AppraisalController::class, 'submit'])->name('appraisals.submit');
        Route::post('appraisals/{appraisal}/acknowledge', [AppraisalController::class, 'acknowledge'])->name('appraisals.acknowledge');
    });

    // Recruitment (Public)
    Route::prefix('careers')->name('careers.')->group(function () {
        Route::get('/', [CareerController::class, 'index'])->name('index');
        Route::get('/{job}', [CareerController::class, 'show'])->name('show');
        Route::get('/{job}/apply', [CareerController::class, 'apply'])->name('apply');
        Route::post('/{job}/apply', [CareerController::class, 'submit'])->name('submit');
        Route::get('/{job}/thank-you', [CareerController::class, 'thankYou'])->name('thank-you');
    });

    // Recruitment (Admin/HR)
    Route::prefix('recruitment')->name('recruitment.')->group(function () {
        Route::resource('jobs', JobPostingController::class);
        Route::resource('applicants', ApplicantController::class);
        Route::get('applicants/{applicant}/download-resume', [ApplicantController::class, 'downloadResume'])->name('applicants.download-resume');
        Route::post('applicants/{applicant}/update-status', [ApplicantController::class, 'updateStatus'])->name('applicants.update-status');
        Route::post('applicants/{applicant}/schedule-interview', [ApplicantController::class, 'scheduleInterview'])->name('applicants.schedule-interview');
    });
});

require __DIR__.'/auth.php';
