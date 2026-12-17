<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizHistoryController extends Controller
{
    public function index()
    {
        $riwayat = DB::table('quiz_attempts')
            ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
            ->join('courses', 'quizzes.course_id', '=', 'courses.id')
            ->where('quiz_attempts.user_id', Auth::id())
            ->select(
                'quiz_attempts.id',
                'quiz_attempts.score',
                'quiz_attempts.is_passed',
                'quiz_attempts.started_at',
                'quiz_attempts.completed_at',
                'quizzes.title as quiz_title',
                'courses.title as course_title',
                'quizzes.passing_score'
            )
            ->orderByDesc('quiz_attempts.completed_at')
            ->get();

        return view('quiz.history', compact('riwayat'));
    }
}