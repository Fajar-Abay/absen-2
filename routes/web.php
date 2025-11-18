<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\AttendanceController;

// ==================== HOME ====================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ==================== DASHBOARD ABSENSI ====================
Route::get('/absensi-dashboard', [AbsensiController::class, 'index'])
    ->name('dashboard.absensi');

// ==================== ABSEN MANUAL ====================
// Form tambah absen
Route::get('/absen/tambah', [AbsensiController::class, 'create'])
    ->name('absen.create');

// Proses form absen manual
Route::post('/absen/store', [AbsensiController::class, 'store'])
    ->name('absen.store');

// Jika ingin langsung akses halaman absen (view)
Route::get('/absen', [AbsensiController::class, 'create'])
    ->name('absen'); // ini juga akan kirim $siswaScan

// ==================== SCAN QR CODE ====================
// Halaman scan QR
Route::get('/scan', function () {
    return view('scan');
})->name('scan');

// Proses scan QR via AJAX
Route::post('/scan/validasi', [QrController::class, 'validasi'])
    ->name('scan.validasi');

// POST scan + selfie menggunakan AttendanceController
Route::post('/scan/process-attendance', [AttendanceController::class, 'processAttendance'])
    ->name('scan.process_attendance');

// ==================== GENERATE QR / BARCODE ====================
// Form generate barcode siswa
Route::get('/generate-barcode', function () {
    return view('generate-barcode');
})->name('barcode.form');

// Proses generate barcode siswa
Route::post('/generate-barcode', [QrController::class,"generate"])->name('barcode.generate');

// Generate QR untuk karyawan (optional)
Route::get('/generate-qr/{employeeId}', function ($employeeId) {
    $qrData = 'EMPLOYEE_ID:' . $employeeId;
    return view('generate-qr', compact('qrData', 'employeeId'));
})->name('employee.generate_qr');

// ==================== UPDATE / DELETE FOTO PROFIL SISWA ====================
Route::post('/update-profile-picture', [AbsensiController::class, 'updateProfilePicture'])
    ->name('update.profile.picture');

Route::post('/siswa/delete-profile-picture', [AbsensiController::class, 'deleteProfilePicture'])
    ->name('siswa.delete_profile_picture');

// ==================== QR CONTROLLER GENERAL ====================
Route::get('/qr', [QrController::class, 'index'])->name('qr.index');
Route::post('/validasi', [QrController::class, 'validasi'])->name('qr.validasi');

Route::get("/user-json", [QrController::class ,"users"])->name("users.json");
