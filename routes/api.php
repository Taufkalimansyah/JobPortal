<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {
    return response()->json(['message' => 'Backend is working!']);
});

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/jobs', [JobController::class, 'index']); // Publik melihat lowongan aktif

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {

    // --- AUTH ---
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', function (Request $request) {
        return $request->user();
    });

                                                                   
    Route::post('/company', [CompanyController::class, 'store']);  
    Route::get('/company/me', [CompanyController::class, 'show']); 

                                                                   
    Route::post('/jobs', [JobController::class, 'store']);         
    Route::get('/my-jobs', [JobController::class, 'myJobs']);      
    Route::put('/jobs/{id}', [JobController::class, 'update']);    
    Route::delete('/jobs/{id}', [JobController::class, 'destroy']);
    Route::post('/jobs/{id}/apply', [JobApplicationController::class, 'apply']);
    Route::get('/my-applications', [JobApplicationController::class, 'myApplications']);
    Route::get('/company/applicants', [JobApplicationController::class, 'getCompanyApplicants']);
    Route::post('/applications/{id}/status', [JobApplicationController::class, 'updateStatus']);

    // ADMIN ROUTES
    Route::prefix('admin')->group(function () {

        // A. STATISTIK DASHBOARD
        Route::get('/stats', [AdminController::class, 'stats']);

        // B. USER MANAGEMENT (Banned User)
        Route::get('/users', [AdminController::class, 'getAllUsers']);
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);

        // C. JOB MANAGEMENT (Hapus Paksa Lowongan Spam)
        Route::get('/jobs', [AdminController::class, 'getAllJobs']);
        Route::delete('/jobs/{id}', [AdminController::class, 'deleteJob']);

        // D. MODERATION (Approval Lowongan Pending)
        Route::get('/jobs/pending', [AdminController::class, 'getPendingJobs']);
        Route::put('/jobs/{id}/approve', [AdminController::class, 'approveJob']);
    });

});
