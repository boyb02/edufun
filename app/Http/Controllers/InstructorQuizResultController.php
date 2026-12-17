<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InstructorQuizResultController extends Controller
{
    private function pastikanPengajar()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengajar',
            403,
            'Akses hanya untuk pengajar.'
        );
    }

    public function index()
    {
        $this->pastikanPengajar();

        // Mengambil seluruh kursus milik pengajar
        // Termasuk kursus yang belum memiliki percobaan kuis
        $courses = DB::table('courses')
            ->where('instructor_id', Auth::id())
            ->orderBy('title')
            ->pluck('title');

        // Mengambil seluruh riwayat pengerjaan kuis
        $results = DB::table('quiz_attempts')
            ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
            ->join('courses', 'quizzes.course_id', '=', 'courses.id')
            ->join('users', 'quiz_attempts.user_id', '=', 'users.id')
            ->where('courses.instructor_id', Auth::id())
            ->where('users.role', 'siswa')
            ->select(
                'quiz_attempts.id as attempt_id',
                'quiz_attempts.score',
                'quiz_attempts.is_passed',
                'quiz_attempts.started_at',
                'quiz_attempts.completed_at',
                'users.name as student_name',
                'users.email as student_email',
                'quizzes.title as quiz_title',
                'quizzes.passing_score',
                'courses.title as course_title'
            )
            ->orderByDesc('quiz_attempts.started_at')
            ->get();

        // Statistik rekap nilai
        $totalAttempts = $results->count();

        $completedResults = $results->filter(function ($result) {
            return !is_null($result->completed_at);
        });

        $completedAttempts = $completedResults->count();

        $totalStudents = $results
            ->pluck('student_email')
            ->unique()
            ->count();

        $passedAttempts = $completedResults
            ->filter(function ($result) {
                return (bool) $result->is_passed;
            })
            ->count();

        $averageScore = $completedResults->isNotEmpty()
            ? round($completedResults->avg('score'), 1)
            : 0;

        return view('pengajar.rekap-nilai.index', compact(
            'results',
            'courses',
            'totalAttempts',
            'completedAttempts',
            'totalStudents',
            'passedAttempts',
            'averageScore'
        ));
    }
}
