<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminComplaintController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PublicAuthController;
use App\Http\Controllers\PublicComplaintController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SetPasswordController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ─── Officer Auth ─────────────────────────────────────────────────────────────
Route::get('/', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// One-time account activation (public)
Route::get('/set-password', [SetPasswordController::class, 'showForm'])->name('set-password.form');
Route::post('/set-password', [SetPasswordController::class, 'update'])->name('set-password.update');

// Force password change (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/change-password', [PasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/change-password', [PasswordController::class, 'update'])->name('password.update');
});

// ─── Officer Portal (protected) ───────────────────────────────────────────────
Route::middleware(['auth', 'force.password.change', 'officer'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('cases', CaseController::class);
    Route::post('cases/{id}/generate-report', [CaseController::class, 'generateReport'])->name('cases.generate-report');
    Route::post('cases/{id}/notes', [CaseController::class, 'storeNote'])->name('cases.notes.store');
    Route::delete('cases/{id}/notes/{noteId}', [CaseController::class, 'destroyNote'])->name('cases.notes.destroy');
    Route::post('cases/{id}/interviews', [CaseController::class, 'storeInterview'])->name('cases.interviews.store');
    Route::delete('cases/{id}/interviews/{interviewId}', [CaseController::class, 'destroyInterview'])->name('cases.interviews.destroy');
    Route::post('cases/{id}/suspects', [CaseController::class, 'storeSuspect'])->name('cases.suspects.store');
    Route::delete('cases/{id}/suspects/{suspectId}', [CaseController::class, 'destroySuspect'])->name('cases.suspects.destroy');
    Route::post('cases/{id}/messages', [CaseController::class, 'storeMessage'])->name('cases.messages.store');
    Route::post('evidence/{id}/custody', [CaseController::class, 'storeCustody'])->name('evidence.custody.store');

    Route::resource('evidence', EvidenceController::class)->except(['edit', 'update']);
    Route::get('evidence/{id}/download', [EvidenceController::class, 'download'])->name('evidence.download');

    Route::resource('reports', ReportController::class)->only(['index', 'show']);

    Route::resource('users', UserController::class)->except(['show']);
    Route::post('users/{id}/resend-credentials', [UserController::class, 'resendCredentials'])->name('users.resend-credentials');

    Route::get('activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');

    // Public complaints management
    Route::get('complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('complaints/evidence/{evidenceId}/download', [AdminComplaintController::class, 'downloadEvidence'])->name('complaints.evidence.download');
    Route::post('complaints/{id}/convert-to-case', [AdminComplaintController::class, 'convertToCase'])->name('complaints.convert-to-case');
    Route::get('complaints/{id}', [AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::patch('complaints/{id}', [AdminComplaintController::class, 'update'])->name('complaints.update');
});

// ─── Public Complaint Portal ──────────────────────────────────────────────────
Route::prefix('portal')->name('portal.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('/', [PublicAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [PublicAuthController::class, 'login'])->name('login.post');
        Route::get('/register', [PublicAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [PublicAuthController::class, 'register'])->name('register.post');
    });

    Route::middleware(['public.user'])->group(function () {
        Route::post('/logout', [PublicAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [PublicComplaintController::class, 'index'])->name('dashboard');
        Route::get('/complaints/create', [PublicComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [PublicComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/{id}', [PublicComplaintController::class, 'show'])->name('complaints.show');
        Route::post('/complaints/{id}/evidence', [PublicComplaintController::class, 'addEvidence'])->name('complaints.evidence.add');
        Route::post('/complaints/{id}/messages', [PublicComplaintController::class, 'sendMessage'])->name('complaints.messages.send');
    });
});
