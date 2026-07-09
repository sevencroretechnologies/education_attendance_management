<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Campus\AcademicYearController;
use App\Http\Controllers\Api\Campus\AttendanceController;
use App\Http\Controllers\Api\Campus\AttendanceSessionController;
use App\Http\Controllers\Api\Campus\DepartmentController;
use App\Http\Controllers\Api\Campus\FacultyAllocationController;
use App\Http\Controllers\Api\Campus\FacultyController;
use App\Http\Controllers\Api\Campus\SectionController;
use App\Http\Controllers\Api\Campus\SemesterController;
use App\Http\Controllers\Api\Campus\StudentController;
use App\Http\Controllers\Api\Campus\SubjectController;
use App\Http\Controllers\Api\Faculty\FacultyPortalController;
use App\Http\Controllers\Api\Institution\CampusController;
use App\Http\Controllers\Api\Institution\DashboardController;
use App\Http\Controllers\Api\Student\StudentPortalController;
use App\Http\Controllers\Api\SuperAdmin\DashboardController as SuperAdminDashboard;
use App\Http\Controllers\Api\SuperAdmin\InstitutionController;
use App\Http\Controllers\Api\SuperAdmin\InstitutionTypeController;
use Illuminate\Support\Facades\Route;

/**
 * Registers the standard CRUD + lifecycle routes for a resource controller.
 */
if (! function_exists('crudRoutes')) {
    function crudRoutes(string $uri, string $controller): void
    {
        Route::get($uri, [$controller, 'index']);
        Route::post($uri, [$controller, 'store']);
        Route::get("{$uri}/{id}", [$controller, 'show'])->whereNumber('id');
        Route::match(['put', 'patch'], "{$uri}/{id}", [$controller, 'update'])->whereNumber('id');
        Route::delete("{$uri}/{id}", [$controller, 'destroy'])->whereNumber('id');
        Route::post("{$uri}/{id}/restore", [$controller, 'restore'])->whereNumber('id');
        Route::delete("{$uri}/{id}/force", [$controller, 'forceDelete'])->whereNumber('id');
        Route::patch("{$uri}/{id}/activate", [$controller, 'activate'])->whereNumber('id');
        Route::patch("{$uri}/{id}/deactivate", [$controller, 'deactivate'])->whereNumber('id');
    }
}

/*
|--------------------------------------------------------------------------
| Public authentication routes
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);
});

/*
|--------------------------------------------------------------------------
| Authenticated routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'active', 'tenant'])->group(function () {
    // Account (all roles)
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::put('profile', [AuthController::class, 'updateProfile']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
    });

    /*
    | Super Admin
    */
    Route::prefix('super-admin')->middleware('role:super_admin')->group(function () {
        crudRoutes('institution-types', InstitutionTypeController::class);
        crudRoutes('institutions', InstitutionController::class);
        Route::post('institutions/{id}/reset-password', [InstitutionController::class, 'resetPassword'])->whereNumber('id');
        Route::get('dashboard', [SuperAdminDashboard::class, 'index']);
        Route::get('analytics', [SuperAdminDashboard::class, 'analytics']);
    });

    /*
    | Institution Admin
    */
    Route::prefix('institution')->middleware('role:institution_admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('analytics', [DashboardController::class, 'analytics']);

        // Institution admins manage every campus in their institution and all of
        // its academic data. The tenant scope restricts reads/writes to the
        // institution's campuses; requests require an in-institution campus_id.
        crudRoutes('campuses', CampusController::class);
        crudRoutes('academic-years', AcademicYearController::class);
        crudRoutes('departments', DepartmentController::class);
        crudRoutes('semesters', SemesterController::class);
        crudRoutes('sections', SectionController::class);
        crudRoutes('subjects', SubjectController::class);
        crudRoutes('faculty', FacultyController::class);
        crudRoutes('students', StudentController::class);
        crudRoutes('faculty-allocations', FacultyAllocationController::class);
        crudRoutes('attendance-sessions', AttendanceSessionController::class);
        Route::post('attendance-sessions/{id}/mark', [AttendanceSessionController::class, 'mark'])->whereNumber('id');
        Route::patch('attendance-sessions/{id}/close', [AttendanceSessionController::class, 'close'])->whereNumber('id');
        Route::patch('attendance-sessions/{id}/reopen', [AttendanceSessionController::class, 'reopen'])->whereNumber('id');
        Route::get('attendance', [AttendanceController::class, 'index']);
        Route::get('attendance/{id}', [AttendanceController::class, 'show'])->whereNumber('id');
        Route::get('reports', [AttendanceController::class, 'index']);
    });

    /*
    | Campus Admin
    */
    Route::prefix('campus')->middleware('role:campus_admin')->group(function () {
        crudRoutes('academic-years', AcademicYearController::class);
        crudRoutes('departments', DepartmentController::class);
        crudRoutes('semesters', SemesterController::class);
        crudRoutes('sections', SectionController::class);
        crudRoutes('subjects', SubjectController::class);
        crudRoutes('faculty', FacultyController::class);
        crudRoutes('students', StudentController::class);
        crudRoutes('faculty-allocations', FacultyAllocationController::class);
        crudRoutes('attendance-sessions', AttendanceSessionController::class);
        Route::post('attendance-sessions/{id}/mark', [AttendanceSessionController::class, 'mark'])->whereNumber('id');
        Route::patch('attendance-sessions/{id}/close', [AttendanceSessionController::class, 'close'])->whereNumber('id');
        Route::patch('attendance-sessions/{id}/reopen', [AttendanceSessionController::class, 'reopen'])->whereNumber('id');
        Route::get('attendance', [AttendanceController::class, 'index']);
        Route::get('attendance/{id}', [AttendanceController::class, 'show'])->whereNumber('id');
        Route::get('dashboard', [App\Http\Controllers\Api\Campus\DashboardController::class, 'index']);
        Route::get('reports', [AttendanceController::class, 'index']);
    });

    /*
    | Faculty
    */
    Route::prefix('faculty')->middleware('role:faculty')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Api\Faculty\DashboardController::class, 'index']);
        Route::get('subjects', [FacultyPortalController::class, 'subjects']);
        Route::get('attendance-sessions', [FacultyPortalController::class, 'sessions']);
        Route::post('attendance-sessions', [FacultyPortalController::class, 'storeSession']);
        Route::get('attendance-sessions/{id}', [FacultyPortalController::class, 'showSession'])->whereNumber('id');
        Route::post('attendance-sessions/{id}/mark', [FacultyPortalController::class, 'mark'])->whereNumber('id');
        Route::patch('attendance-sessions/{id}/close', [FacultyPortalController::class, 'close'])->whereNumber('id');
        Route::get('attendance-history', [FacultyPortalController::class, 'history']);
        Route::get('reports', [FacultyPortalController::class, 'history']);
    });

    /*
    | Student
    */
    Route::prefix('student')->middleware('role:student')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Api\Student\DashboardController::class, 'index']);
        Route::get('profile', [StudentPortalController::class, 'profile']);
        Route::get('academic-info', [StudentPortalController::class, 'academicInfo']);
        Route::get('attendance', [StudentPortalController::class, 'attendance']);
        Route::get('attendance-percentage', [StudentPortalController::class, 'percentage']);
        Route::get('reports', [StudentPortalController::class, 'reports']);
    });
});
