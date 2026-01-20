<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\PasswordDirectController;
use App\Http\Controllers\Auth\ResetPasswordNoEmailController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\PolyclinicController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\SpecializationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// -------------------
// Halaman publik
// -------------------
use App\Models\Queue;

Route::get('/', function () {

    return view('welcome');
});

Route::get('/display', function () {

    return view('display');
});


// -------------------
// Password Reset (bypass email)
// -------------------
Route::get('/forgot-password-direct', function () {
    return view('auth.forgot-password-direct');
})->name('password.direct.request');

Route::post('/forgot-password-direct', [PasswordDirectController::class, 'store'])
    ->name('password.direct');

Route::get('/reset-password-direct/{token}', [ResetPasswordNoEmailController::class, 'create'])
    ->name('password.direct.reset');

Route::post('/reset-password-direct', [ResetPasswordNoEmailController::class, 'store'])
    ->name('password.direct.update');

Route::get('/queues/active-public', [QueueController::class, 'activePublicJson'])
    ->name('queues.active-public');

Route::get('/queues/table-queues', [QueueController::class, 'tableQueuePublicJson'])
    ->name('queues.table-queues');



use App\Http\Controllers\SystemSettingController;

// -------------------
// Routes yang membutuhkan login
// -------------------
Route::middleware(['auth'])->group(function () {

    // Dashboard (tambahkan verified jika perlu)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::resource('specializations', SpecializationController::class);
    Route::patch('specializations/{specialization}/status', [SpecializationController::class, 'updateStatus'])->name('specializations.updateStatus');

    Route::resource('polyclinics', PolyclinicController::class);
    Route::patch('polyclinics/{polyclinic}/status', [PolyclinicController::class, 'updateStatus'])->name('polyclinics.updateStatus');

    // CRUD Dokter
    Route::resource('doctors', DoctorController::class);
    Route::patch('doctors/{doctor}/status', [DoctorController::class, 'updateStatus'])->name('doctors.updateStatus');

    // Tampilkan form assign
    Route::get('/doctors/{doctor}/specializations', [DoctorController::class, 'editSpecializations'])->name('doctors.specializations.edit');

    // Simpan perubahan
    Route::post('/doctors/{doctor}/specializations', [DoctorController::class, 'updateSpecializations'])->name('doctors.specializations.update');



    // CRUD Jadwal Dokter
    Route::resource('doctor-schedules', DoctorScheduleController::class);
    Route::patch('doctor-schedules/{doctorSchedule}/status', [DoctorScheduleController::class, 'updateStatus'])->name('doctor-schedules.updateStatus');

    Route::resource('queues', QueueController::class);
    Route::prefix('queues/{queue}')->group(function () {
        Route::post('/call',   [QueueController::class, 'call'])->name('queues.call');
        Route::post('/serve',  [QueueController::class, 'serve'])->name('queues.serve');
        Route::post('/finish', [QueueController::class, 'finish'])->name('queues.finish');
        Route::post('/cancel', [QueueController::class, 'cancel'])->name('queues.cancel');
        Route::post('/skip',   [QueueController::class, 'skip'])->name('queues.skip');
    });
    Route::patch('/queues/{queue}/status', [QueueController::class, 'updateStatus'])
        ->name('queues.update-status');

    Route::get('/queues/active-json', [QueueController::class, 'activeJson'])->name('queues.active-json');




    Route::get('/system-settings', [SystemSettingController::class, 'index'])->name('system-settings.index');
    Route::post('/system-settings', [SystemSettingController::class, 'store'])->name('system-settings.store');

    // API endpoint untuk AJAX polling
    Route::get('/api/system-settings', [SystemSettingController::class, 'getSettings'])->name('system-settings.api');
});

Route::get('/queues/active-json', [QueueController::class, 'activeJson'])->name('queues.active-json');


// web.php (tanpa middleware auth)


// Polling realtime untuk antrian
Route::get('/queues/{queue:queue_code}/poll', [QueueController::class, 'poll'])
    ->name('queues.poll');

// ================= PUBLIK =================
Route::get('/ambil-antrian', [QueueController::class, 'createPublic'])
    ->name('queue.public.create');

Route::post('/ambil-antrian', [QueueController::class, 'store'])
    ->name('queue.public.store');






Route::get('antrian-saya', [QueueController::class, 'myQueue'])->name('queues.my');

// ================= PUBLIK =================
Route::get('/ambil-antrian', [QueueController::class, 'createPublic'])
    ->name('queue.public.create');

Route::post('/ambil-antrian', [QueueController::class, 'store'])
    ->name('queue.public.store');

Route::get('/antrian/{queue}/status', [QueueController::class, 'pollStatus'])
    ->name('queue.poll');

Route::get('/antrian/{queue:queue_code}', [QueueController::class, 'publicShow'])
    ->name('queue.public.success');


// -------------------
// Auth routes bawaan Laravel
// -------------------
require __DIR__ . '/auth.php';
