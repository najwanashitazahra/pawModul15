
<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::redirect('/', '/employees');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'authenticate'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');

    Route::get('profile', ProfileController::class)->name('profile');

    // DataTables Server-Side
    Route::get('getEmployees', [EmployeeController::class, 'getData'])->name('employees.getData');

    // Export Excel
    Route::get('exportExcel', [EmployeeController::class, 'exportExcel'])->name('employees.exportExcel');

    // Export PDF
    Route::get('exportPdf', [EmployeeController::class, 'exportPdf'])->name('employees.exportPdf');

    Route::resource('employees', EmployeeController::class);

    // Download CV
    Route::get('download-file/{employeeId}', [EmployeeController::class, 'downloadFile'])
        ->name('employees.downloadFile');

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Local Disk
    Route::get('/local-disk', function () {
        Storage::disk('local')->put(
            'local-example.txt',
            'This is local example content'
        );

        return Storage::disk('local')->path('local-example.txt');
    });

    // Public Disk
    Route::get('/public-disk', function () {
        Storage::disk('public')->put(
            'public-example.txt',
            'This is public example content'
        );

        return Storage::disk('public')->url('public-example.txt');
    });

    // Retrieve Local File
    Route::get('/retrieve-local-file', function () {
        if (Storage::disk('local')->exists('local-example.txt')) {
            return Storage::disk('local')->get('local-example.txt');
        }

        return 'File not found';
    });

    // Retrieve Public File
    Route::get('/retrieve-public-file', function () {
        if (Storage::disk('public')->exists('public-example.txt')) {
            return Storage::disk('public')->get('public-example.txt');
        }

        return 'File not found';
    });

    // Download Local File
    Route::get('/download-local-file', function () {
        return Storage::disk('local')->download(
            'local-example.txt',
            'local-file.txt'
        );
    });

    // Download Public File
    Route::get('/download-public-file', function () {
        return Storage::disk('public')->download(
            'public-example.txt',
            'public-file.txt'
        );
    });

    // File URL
    Route::get('/file-url', function () {
        return Storage::disk('public')->url('public-example.txt');
    });

    // File Size
    Route::get('/file-size', function () {
        return Storage::disk('local')->size('local-example.txt');
    });

    // File Path
    Route::get('/file-path', function () {
        return Storage::disk('local')->path('local-example.txt');
    });

    // Upload Example - Form
    Route::get('/upload-example', function () {
        return view('upload_example');
    });

    // Upload Example - Process
    Route::post('/upload-example', function (Request $request) {
        $path = $request->file('avatar')->store('avatars', 'public');

        return Storage::disk('public')->url($path);
    });

    // Delete Local File
    Route::get('/delete-local-file', function () {
        Storage::disk('local')->delete('local-example.txt');

        return 'Deleted';
    });

    // Delete Public File
    Route::get('/delete-public-file', function () {
        Storage::disk('public')->delete('public-example.txt');

        return 'Deleted';
    });
});
