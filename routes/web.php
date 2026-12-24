<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\PageController;

use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\BatchController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AttendanceSessionController;
use App\Http\Controllers\Admin\ExaminationController;
use App\Http\Controllers\Admin\ExamResultController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\StaffLeaveController;


Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
    // Route::resource('students', StudentController::class);
    Route::resource('staff', StaffController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('batches', BatchController::class);
    Route::resource('enrollments', EnrollmentController::class);
    Route::resource('attendance', AttendanceController::class);
    Route::resource('attendance-sessions', AttendanceSessionController::class);
    Route::resource('examinations', ExaminationController::class);
    Route::resource('exam-results', ExamResultController::class);
    Route::resource('payments', PaymentController::class);
    Route::resource('certificates', CertificateController::class);
    Route::resource('staff-leaves', StaffLeaveController::class);


    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    Route::post('/students', [StudentController::class, 'store'])
        ->name('students.store');

    Route::put('/students/{student}', [StudentController::class, 'update'])
    ->name('students.update');

    Route::delete('/students/{student}', [StudentController::class, 'destroy'])
        ->name('students.destroy');

    Route::get('/students/bulk-import', [StudentController::class, 'bulkImportForm'])
    ->name('students.bulk-import');

    Route::post('/students/bulk-import', [StudentController::class, 'bulkImport'])
        ->name('students.bulk-import.store');

    Route::get('/students/bulk-import/template', [StudentController::class, 'downloadTemplate'])
        ->name('students.bulk-import.template');

    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');

    Route::put('/courses/{course}', [CourseController::class, 'update'])
        ->name('courses.update');

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');


    Route::get('/certificates', [CertificateController::class, 'index'])
            ->name('certificates.index');

        Route::get('/certificates/create', [CertificateController::class, 'create'])
            ->name('certificates.create');

        Route::post('/certificates', [CertificateController::class, 'store'])
            ->name('certificates.store');

        Route::get('/certificates/{id}', [CertificateController::class, 'show'])
            ->name('certificates.show');

        Route::get('/certificates/{id}/pdf', [CertificateController::class, 'pdf'])
            ->name('certificates.pdf');

        Route::get('/certificates/{id}/download', [CertificateController::class, 'download'])
            ->name('certificates.download');

        Route::delete('/certificates/{id}', [CertificateController::class, 'destroy'])
            ->name('certificates.destroy');

      
});
Auth::routes();

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/courses', [PageController::class, 'courses'])->name('courses');
Route::get('/facilities', [PageController::class, 'facilities'])->name('facilities');
Route::get('/verify', [PageController::class, 'verify'])->name('verify');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');




Route::get('/verify-certificate/{certificate_no}', [
    CertificateController::class,
    'verifyJson'
])->name('certificate.verify.json');

  Route::get('/certificates/verify/{certificate_no}', [CertificateController::class, 'verify'])
            ->name('certificate.verify');