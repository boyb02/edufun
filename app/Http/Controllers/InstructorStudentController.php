<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InstructorStudentController extends Controller
{
    // Memastikan pengguna adalah pengajar
    private function pastikanPengajar()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengajar',
            403,
            'Akses hanya untuk pengajar.'
        );
    }

    // =====================================
    // DAFTAR DATA SISWA
    // =====================================

    public function index()
    {
        $this->pastikanPengajar();

        $students = DB::table('enrollments')
            ->join('users', 'enrollments.user_id', '=', 'users.id')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->where('courses.instructor_id', Auth::id())
            ->select(
                'users.id as student_id',
                'users.name',
                'users.email',
                'courses.id as course_id',
                'courses.title as course_title',
                'enrollments.status',
                'enrollments.enrolled_at'
            )
            ->orderByDesc('enrollments.enrolled_at')
            ->get();

        $totalStudents = $students
            ->pluck('student_id')
            ->unique()
            ->count();

        $totalEnrollments = $students->count();

        return view(
            'pengajar.siswa.index',
            compact('students', 'totalStudents', 'totalEnrollments')
        );
    }

    // =====================================
    // DETAIL PROGRES SISWA
    // =====================================

    public function show($studentId, $courseId)
    {
        $this->pastikanPengajar();

        // Pastikan kursus merupakan milik pengajar
        $course = DB::table('courses')
            ->where('id', $courseId)
            ->where('instructor_id', Auth::id())
            ->first();

        abort_if(!$course, 404, 'Kursus tidak ditemukan.');

        // Pastikan siswa benar-benar terdaftar pada kursus
        $student = DB::table('enrollments')
            ->join('users', 'enrollments.user_id', '=', 'users.id')
            ->where('enrollments.user_id', $studentId)
            ->where('enrollments.course_id', $courseId)
            ->where('users.role', 'siswa')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'enrollments.status',
                'enrollments.enrolled_at'
            )
            ->first();

        abort_if(!$student, 404, 'Data siswa tidak ditemukan.');

        // Menghitung seluruh modul kursus
        $totalModules = DB::table('modules')
            ->where('course_id', $courseId)
            ->count();

        // Menghitung modul yang sudah diselesaikan siswa
        $completedModules = DB::table('learning_progress')
            ->join('modules', 'learning_progress.module_id', '=', 'modules.id')
            ->where('modules.course_id', $courseId)
            ->where('learning_progress.user_id', $studentId)
            ->where('learning_progress.is_completed', 1)
            ->count();

        // Menghitung persentase progres
        $progressPercentage = $totalModules > 0
            ? round(($completedModules / $totalModules) * 100)
            : 0;

        // Mengambil daftar modul beserta status penyelesaian
        $modules = DB::table('modules')
            ->leftJoin('learning_progress', function ($join) use ($studentId) {
                $join->on('modules.id', '=', 'learning_progress.module_id')
                    ->where('learning_progress.user_id', '=', $studentId);
            })
            ->where('modules.course_id', $courseId)
            ->select(
                'modules.id',
                'modules.title',
                'modules.duration',
                'modules.order',
                'learning_progress.is_completed',
                'learning_progress.completed_at'
            )
            ->orderBy('modules.order')
            ->get();

        // Mengambil kuis dan nilai pengerjaan terakhir siswa
        $quizzes = DB::table('quizzes')
            ->where('course_id', $courseId)
            ->where('is_published', 1)
            ->orderBy('created_at')
            ->get();

        foreach ($quizzes as $quiz) {
            $quiz->latest_attempt = DB::table('quiz_attempts')
                ->where('quiz_id', $quiz->id)
                ->where('user_id', $studentId)
                ->orderByDesc('completed_at')
                ->orderByDesc('id')
                ->first();
        }

        return view(
            'pengajar.siswa.show',
            compact(
                'student',
                'course',
                'totalModules',
                'completedModules',
                'progressPercentage',
                'modules',
                'quizzes'
            )
        );
    }
}
