<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeminarController;
use App\Http\Controllers\AuthController;

// =========================================================================
// PUBLIC / GUEST ROUTES
// =========================================================================
Route::get('/', [PageController::class, 'landing'])->name('landing');
Route::get('/register', [PageController::class, 'register'])->name('register');

// Authentication Flows
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =========================================================================
// CLIENT PORTAL ROUTES (Unified Group)
// =========================================================================
Route::middleware(['auth'])->prefix('client')->group(function () {
    
    // Client Dashboard / Seminar Listings
    Route::get('/seminars', [SeminarController::class, 'index'])->name('client.seminars.index');
    
    // Create & Store Seminars
    Route::get('/seminars/create', [SeminarController::class, 'create'])->name('client.seminars.create');
    Route::post('/seminars', [SeminarController::class, 'store'])->name('client.seminars.store');

    // ADD THIS LINE RIGHT HERE BEFORE THE REST OF YOUR ROUTES:
    Route::get('/my-events', [SeminarController::class, 'joinedEvents'])->name('client.seminars.joined');

    // Manage, Update, and Delete Seminars
    Route::get('/seminars/{id}/manage', [SeminarController::class, 'manage'])->name('client.seminars.manage');
    Route::put('/seminars/{id}', [SeminarController::class, 'update'])->name('client.seminars.update');
    Route::delete('/seminars/{id}', [SeminarController::class, 'destroy'])->name('client.seminars.destroy');
    
    // View individual seminar session details
    Route::get('/seminars/{id}', [PageController::class, 'viewSeminarSessions'])->name('client.sessions');
    
    // Process registration & auto-enrollment
    Route::post('/seminars/{event_id}/register', [SeminarController::class, 'register'])->name('client.seminars.register');
    Route::delete('/seminars/{event_id}/unregister', [SeminarController::class, 'unregister'])->name('client.seminars.unregister');
    Route::post('/seminars/{id}/sessions', [SeminarController::class, 'storeSession'])->name('client.seminars.storeSession');
});


// =========================================================================
// HOST PORTAL ROUTES
// =========================================================================
Route::middleware(['auth'])->prefix('portal/host')->group(function () {
    Route::get('/', [PageController::class, 'portalHost'])->name('portal.host');
    Route::get('/materials', [PageController::class, 'manageMaterials'])->name('portal.materials');
    Route::post('/materials/upload', [PageController::class, 'uploadMaterial'])->name('portal.materials.upload');
    Route::get('/tracks', [PageController::class, 'trackSessions'])->name('portal.tracks');
    Route::get('/certificates', [PageController::class, 'manageCertificates'])->name('portal.certificates');
    Route::post('/certificates/save', [PageController::class, 'uploadCertificateDesign'])->name('portal.certificates.save');
    Route::get('/events', [PageController::class, 'browseEvents'])->name('portal.browse-events');
});


// =========================================================================
// ADMIN CONTROL PANELS
// =========================================================================
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [PageController::class, 'adminConsole'])->name('admin.dashboard');
    Route::get('/seminars', [PageController::class, 'browseEvents'])->name('seminars');
    Route::get('/events', [PageController::class, 'browseEvents'])->name('admin.events.index');
    Route::get('/events/create', [PageController::class, 'createEvent'])->name('admin.events.create');
    Route::post('/events', [PageController::class, 'storeEvent'])->name('admin.events.store');
    Route::get('/sessions', [PageController::class, 'adminConsole'])->name('admin.sessions.index');
    Route::get('/users', [PageController::class, 'adminConsole'])->name('admin.users.index');
    Route::get('/enrollments', [PageController::class, 'adminConsole'])->name('admin.enrollments.index');
});