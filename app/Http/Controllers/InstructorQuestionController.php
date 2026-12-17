<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InstructorQuestionController extends Controller
{
    // Memastikan pengguna adalah pengajar
    private function pastikanPengajar()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengajar',
            403
        );
    }

    // Mengambil kuis milik pengajar yang sedang login
    private function cariKuis($quizId)
    {
        $quiz = DB::table('quizzes')
            ->join('courses', 'quizzes.course_id', '=', 'courses.id')
            ->where('quizzes.id', $quizId)
            ->where('courses.instructor_id', Auth::id())
            ->select(
                'quizzes.*',
                'courses.title as course_title'
            )
            ->first();

        abort_if(!$quiz, 404);

        return $quiz;
    }

    // Menampilkan daftar pertanyaan
    public function index($quizId)
    {
        $this->pastikanPengajar();

        $quiz = $this->cariKuis($quizId);

        $questions = DB::table('questions')
            ->where('quiz_id', $quizId)
            ->orderBy('order')
            ->get();

        foreach ($questions as $question) {
            $question->options = DB::table('question_options')
                ->where('question_id', $question->id)
                ->orderBy('option_label')
                ->get();
        }

        return view(
            'pengajar.pertanyaan.index',
            compact('quiz', 'questions')
        );
    }

    // Menampilkan form tambah pertanyaan
    public function create($quizId)
    {
        $this->pastikanPengajar();

        $quiz = $this->cariKuis($quizId);

        return view(
            'pengajar.pertanyaan.create',
            compact('quiz')
        );
    }

    // Menyimpan pertanyaan baru
    public function store(Request $request, $quizId)
    {
        $this->pastikanPengajar();

        $quiz = $this->cariKuis($quizId);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'points' => 'required|integer|min:1',
            'options' => 'required|array|size:4',
            'options.A' => 'required|string',
            'options.B' => 'required|string',
            'options.C' => 'required|string',
            'options.D' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
        ]);

        DB::transaction(function () use ($validated, $quizId) {

            $lastOrder = DB::table('questions')
                ->where('quiz_id', $quizId)
                ->max('order');

            $questionId = DB::table('questions')->insertGetId([
                'quiz_id' => $quizId,
                'question_text' => $validated['question_text'],
                'points' => $validated['points'],
                'order' => ($lastOrder ?? 0) + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($validated['options'] as $label => $optionText) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $label,
                    'option_text' => $optionText,
                    'is_correct' => $label === $validated['correct_answer'] ? 1 : 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('pengajar.pertanyaan.index', $quizId)
            ->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    // Menampilkan form edit pertanyaan
    public function edit($id)
    {
        $this->pastikanPengajar();

        $question = DB::table('questions')
            ->join('quizzes', 'questions.quiz_id', '=', 'quizzes.id')
            ->join('courses', 'quizzes.course_id', '=', 'courses.id')
            ->where('questions.id', $id)
            ->where('courses.instructor_id', Auth::id())
            ->select(
                'questions.*',
                'quizzes.title as quiz_title'
            )
            ->first();

        abort_if(!$question, 404);

        $options = DB::table('question_options')
            ->where('question_id', $id)
            ->orderBy('option_label')
            ->get();

        $quiz = DB::table('quizzes')
            ->where('id', $question->quiz_id)
            ->first();

        return view(
            'pengajar.pertanyaan.edit',
            compact('question', 'options', 'quiz')
        );
    }

    // Memperbarui pertanyaan dan pilihan jawaban
    public function update(Request $request, $id)
    {
        $this->pastikanPengajar();

        $question = DB::table('questions')
            ->join('quizzes', 'questions.quiz_id', '=', 'quizzes.id')
            ->join('courses', 'quizzes.course_id', '=', 'courses.id')
            ->where('questions.id', $id)
            ->where('courses.instructor_id', Auth::id())
            ->select('questions.*')
            ->first();

        abort_if(!$question, 404);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'points' => 'required|integer|min:1',
            'options' => 'required|array|size:4',
            'options.A' => 'required|string',
            'options.B' => 'required|string',
            'options.C' => 'required|string',
            'options.D' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
        ]);

        DB::transaction(function () use ($validated, $id) {

            DB::table('questions')
                ->where('id', $id)
                ->update([
                    'question_text' => $validated['question_text'],
                    'points' => $validated['points'],
                    'updated_at' => now(),
                ]);

            foreach ($validated['options'] as $label => $optionText) {

                $existingOption = DB::table('question_options')
                    ->where('question_id', $id)
                    ->where('option_label', $label)
                    ->first();

                $optionData = [
                    'option_text' => $optionText,
                    'is_correct' => $label === $validated['correct_answer'] ? 1 : 0,
                    'updated_at' => now(),
                ];

                if ($existingOption) {
                    DB::table('question_options')
                        ->where('id', $existingOption->id)
                        ->update($optionData);
                } else {
                    DB::table('question_options')->insert([
                        'question_id' => $id,
                        'option_label' => $label,
                        'option_text' => $optionText,
                        'is_correct' => $label === $validated['correct_answer'] ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('pengajar.pertanyaan.index', $question->quiz_id)
            ->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    // Menghapus pertanyaan
    public function destroy($id)
    {
        $this->pastikanPengajar();

        $question = DB::table('questions')
            ->join('quizzes', 'questions.quiz_id', '=', 'quizzes.id')
            ->join('courses', 'quizzes.course_id', '=', 'courses.id')
            ->where('questions.id', $id)
            ->where('courses.instructor_id', Auth::id())
            ->select('questions.*')
            ->first();

        abort_if(!$question, 404);

        // Memeriksa apakah pertanyaan sudah digunakan siswa
        $hasAnswers = DB::table('quiz_answers')
            ->where('question_id', $id)
            ->exists();

        if ($hasAnswers) {
            return back()->with(
                'error',
                'Pertanyaan tidak dapat dihapus karena sudah digunakan dalam pengerjaan kuis siswa.'
            );
        }

        DB::transaction(function () use ($id) {

            DB::table('question_options')
                ->where('question_id', $id)
                ->delete();

            DB::table('questions')
                ->where('id', $id)
                ->delete();
        });

        return back()->with(
            'success',
            'Pertanyaan berhasil dihapus.'
        );
    }
}
