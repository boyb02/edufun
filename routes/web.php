
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\StudentPageController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizHistoryController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\InstructorCourseController;
use App\Http\Controllers\InstructorModuleController;
use App\Http\Controllers\InstructorQuizController;
use App\Http\Controllers\InstructorQuestionController;
use App\Http\Controllers\InstructorStudentController;
use App\Http\Controllers\InstructorQuizResultController;


// =====================================
// HALAMAN UTAMA
// =====================================

Route::get('/', function () {
    return view('beranda');
})->name('home');


// =====================================
// LOGIN DAN REGISTRASI
// =====================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.process');

});


// =====================================
// DASHBOARD
// =====================================

Route::get('/dashboard', function () {

    if (auth()->user()->role === 'pengajar') {
        return view('dashboard.pengajar');
    }

    return app(DashboardController::class)->siswa();

})->middleware('auth')->name('dashboard');


// =====================================
// LOGOUT
// =====================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// =====================================
// KATALOG DAN DETAIL KURSUS
// =====================================

// Dapat diakses pengunjung dan pengguna yang sudah login

Route::get('/kursus', [CatalogController::class, 'index'])
    ->name('kursus.index');

Route::get('/kursus/{slug}', [CourseController::class, 'show'])
    ->name('kursus.show');


// =====================================
// FITUR KHUSUS SISWA
// =====================================

Route::middleware(['auth', 'role:siswa'])->group(function () {

    // ---------------------------------
    // PENDAFTARAN KURSUS
    // ---------------------------------

    Route::post('/kursus/{slug}/daftar', [EnrollmentController::class, 'store'])
        ->name('kursus.daftar');


    // ---------------------------------
    // FITUR BELAJAR
    // ---------------------------------

    Route::get('/belajar/{slug}', [LearningController::class, 'show'])
        ->name('learning.show');

    Route::post('/belajar/{slug}/modul/{moduleId}/selesai',
        [LearningController::class, 'complete'])
        ->name('learning.complete');


    // ---------------------------------
    // KURSUS SAYA DAN JADWAL BELAJAR
    // ---------------------------------

    Route::get('/kursus-saya', [StudentPageController::class, 'kursusSaya'])
        ->name('kursus.saya');

    Route::get('/jadwal-belajar', [StudentPageController::class, 'jadwalBelajar'])
        ->name('jadwal.belajar');


    // ---------------------------------
    // FITUR KUIS SISWA
    // ---------------------------------

    Route::get('/kursus/{slug}/kuis', [QuizController::class, 'index'])
        ->name('quizzes.index');

    Route::get('/kuis/hasil/{attemptId}', [QuizController::class, 'result'])
        ->name('quizzes.result');

    Route::get('/kuis/{quizId}', [QuizController::class, 'show'])
        ->name('quizzes.show');

    Route::post('/kuis/{quizId}/submit', [QuizController::class, 'submit'])
        ->name('quizzes.submit');

    Route::get('/riwayat-kuis', [QuizHistoryController::class, 'index'])
        ->name('quizzes.history');


    // ---------------------------------
    // FITUR SERTIFIKAT
    // ---------------------------------

    Route::get('/sertifikat', [CertificateController::class, 'index'])
        ->name('certificates.index');

    Route::get('/sertifikat/{id}/download', [CertificateController::class, 'download'])
        ->name('certificates.download');

});


// =====================================
// PENGATURAN AKUN
// =====================================

// Dapat digunakan Siswa dan Pengajar

Route::middleware('auth')->group(function () {

    Route::get('/pengaturan', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::put('/pengaturan/profil', [SettingsController::class, 'updateProfile'])
        ->name('settings.profile');

    Route::put('/pengaturan/password', [SettingsController::class, 'updatePassword'])
        ->name('settings.password');

});


// =====================================
// FITUR KHUSUS PENGAJAR
// =====================================

Route::middleware(['auth', 'role:pengajar'])
    ->prefix('pengajar')
    ->name('pengajar.')
    ->group(function () {


        // =====================================
        // REKAP NILAI SISWA
        // =====================================

        Route::get('/rekap-nilai', [InstructorQuizResultController::class, 'index'])
            ->name('rekap-nilai.index');


        // =====================================
        // DATA SISWA
        // =====================================

        Route::get('/siswa', [InstructorStudentController::class, 'index'])
            ->name('siswa.index');

        Route::get('/siswa/{studentId}/kursus/{courseId}',
            [InstructorStudentController::class, 'show'])
            ->name('siswa.show');


        // =====================================
        // KELOLA KURSUS
        // =====================================

        Route::get('/kursus', [InstructorCourseController::class, 'index'])
            ->name('kursus.index');

        Route::get('/kursus/tambah', [InstructorCourseController::class, 'create'])
            ->name('kursus.create');

        Route::post('/kursus', [InstructorCourseController::class, 'store'])
            ->name('kursus.store');

        Route::get('/kursus/{id}/edit', [InstructorCourseController::class, 'edit'])
            ->name('kursus.edit');

        Route::put('/kursus/{id}', [InstructorCourseController::class, 'update'])
            ->name('kursus.update');

        Route::delete('/kursus/{id}', [InstructorCourseController::class, 'destroy'])
            ->name('kursus.destroy');

        Route::patch('/kursus/{id}/publikasi', [InstructorCourseController::class, 'togglePublish'])
            ->name('kursus.publish');


        // =====================================
        // KELOLA MODUL
        // =====================================

        // Halaman memilih kursus

        Route::get('/modul', [InstructorModuleController::class, 'courses'])
            ->name('modul.courses');

        // Daftar modul berdasarkan kursus

        Route::get('/kursus/{courseId}/modul', [InstructorModuleController::class, 'index'])
            ->name('modul.index');

        // Tambah modul

        Route::get('/kursus/{courseId}/modul/tambah', [InstructorModuleController::class, 'create'])
            ->name('modul.create');

        Route::post('/kursus/{courseId}/modul', [InstructorModuleController::class, 'store'])
            ->name('modul.store');

        // Edit modul

        Route::get('/modul/{id}/edit', [InstructorModuleController::class, 'edit'])
            ->name('modul.edit');

        Route::put('/modul/{id}', [InstructorModuleController::class, 'update'])
            ->name('modul.update');

        // Hapus modul

        Route::delete('/modul/{id}', [InstructorModuleController::class, 'destroy'])
            ->name('modul.destroy');


        // =====================================
        // KELOLA KUIS
        // =====================================

        // Halaman memilih kursus

        Route::get('/kuis', [InstructorQuizController::class, 'courses'])
            ->name('kuis.courses');

        // Daftar kuis berdasarkan kursus

        Route::get('/kursus/{courseId}/kuis', [InstructorQuizController::class, 'index'])
            ->name('kuis.index');

        // Tambah kuis

        Route::get('/kursus/{courseId}/kuis/tambah', [InstructorQuizController::class, 'create'])
            ->name('kuis.create');

        Route::post('/kursus/{courseId}/kuis', [InstructorQuizController::class, 'store'])
            ->name('kuis.store');

        // Edit kuis

        Route::get('/kuis/{id}/edit', [InstructorQuizController::class, 'edit'])
            ->name('kuis.edit');

        Route::put('/kuis/{id}', [InstructorQuizController::class, 'update'])
            ->name('kuis.update');

        // Hapus kuis

        Route::delete('/kuis/{id}', [InstructorQuizController::class, 'destroy'])
            ->name('kuis.destroy');

        // Publikasi kuis

        Route::patch('/kuis/{id}/publikasi', [InstructorQuizController::class, 'togglePublish'])
            ->name('kuis.publish');


        // =====================================
        // KELOLA PERTANYAAN KUIS
        // =====================================

        // Daftar pertanyaan

        Route::get('/kuis/{quizId}/pertanyaan', [InstructorQuestionController::class, 'index'])
            ->name('pertanyaan.index');

        // Tambah pertanyaan

        Route::get('/kuis/{quizId}/pertanyaan/tambah', [InstructorQuestionController::class, 'create'])
            ->name('pertanyaan.create');

        Route::post('/kuis/{quizId}/pertanyaan', [InstructorQuestionController::class, 'store'])
            ->name('pertanyaan.store');

        // Edit pertanyaan

        Route::get('/pertanyaan/{id}/edit', [InstructorQuestionController::class, 'edit'])
            ->name('pertanyaan.edit');

        Route::put('/pertanyaan/{id}', [InstructorQuestionController::class, 'update'])
            ->name('pertanyaan.update');

        // Hapus pertanyaan

        Route::delete('/pertanyaan/{id}', [InstructorQuestionController::class, 'destroy'])
            ->name('pertanyaan.destroy');

    });
