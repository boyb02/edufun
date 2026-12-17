<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InstructorQuizController extends Controller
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

    // Mencari kursus milik pengajar
    private function cariKursus($courseId)
    {
        $course = DB::table('courses')
            ->where('id', $courseId)
            ->where('instructor_id', Auth::id())
            ->first();

        abort_if(!$course, 404, 'Kursus tidak ditemukan.');

        return $course;
    }

    // Mencari kuis milik pengajar
    private function cariKuis($id)
    {
        $quiz = DB::table('quizzes')
            ->join('courses', 'quizzes.course_id', '=', 'courses.id')
            ->where('quizzes.id', $id)
            ->where('courses.instructor_id', Auth::id())
            ->select('quizzes.*')
            ->first();

        abort_if(!$quiz, 404, 'Kuis tidak ditemukan.');

        return $quiz;
    }

    // =====================================
    // HALAMAN PILIHAN KURSUS
    // =====================================

    public function courses()
    {
        $this->pastikanPengajar();

        $courses = DB::table('courses')
            ->where('instructor_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('pengajar.kuis.courses', compact('courses'));
    }

    // =====================================
    // DAFTAR KUIS BERDASARKAN KURSUS
    // =====================================

    public function index($courseId)
    {
        $this->pastikanPengajar();

        $course = $this->cariKursus($courseId);

        $quizzes = DB::table('quizzes')
            ->where('course_id', $courseId)
            ->orderByDesc('created_at')
            ->get();

        foreach ($quizzes as $quiz) {
            $quiz->question_count = DB::table('questions')
                ->where('quiz_id', $quiz->id)
                ->count();
        }

        return view('pengajar.kuis.index', compact(
            'course',
            'quizzes'
        ));
    }

    // =====================================
    // FORM TAMBAH KUIS
    // =====================================

    public function create($courseId)
    {
        $this->pastikanPengajar();

        $course = $this->cariKursus($courseId);

        return view('pengajar.kuis.create', compact('course'));
    }

    // =====================================
    // SIMPAN KUIS BARU
    // =====================================

    public function store(Request $request, $courseId)
    {
        $this->pastikanPengajar();

        $course = $this->cariKursus($courseId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
        ]);

        DB::table('quizzes')->insert([
            'course_id' => $course->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'duration' => $validated['duration'],
            'passing_score' => $validated['passing_score'],
            'is_published' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('pengajar.kuis.index', $course->id)
            ->with(
                'success',
                'Kuis berhasil ditambahkan. Silakan tambahkan pertanyaan dan pilihan jawaban.'
            );
    }

    // =====================================
    // FORM EDIT KUIS
    // =====================================

    public function edit($id)
    {
        $this->pastikanPengajar();

        $quiz = $this->cariKuis($id);

        $course = $this->cariKursus($quiz->course_id);

        return view('pengajar.kuis.edit', compact(
            'quiz',
            'course'
        ));
    }

    // =====================================
    // PERBARUI KUIS
    // =====================================

    public function update(Request $request, $id)
    {
        $this->pastikanPengajar();

        $quiz = $this->cariKuis($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
        ]);

        DB::table('quizzes')
            ->where('id', $quiz->id)
            ->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'duration' => $validated['duration'],
                'passing_score' => $validated['passing_score'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('pengajar.kuis.index', $quiz->course_id)
            ->with('success', 'Kuis berhasil diperbarui.');
    }

    // =====================================
    // HAPUS KUIS
    // =====================================

    public function destroy($id)
    {
        $this->pastikanPengajar();

        $quiz = $this->cariKuis($id);

        // Periksa apakah kuis sudah pernah dikerjakan siswa
        $hasAttempts = DB::table('quiz_attempts')
            ->where('quiz_id', $quiz->id)
            ->exists();

        if ($hasAttempts) {
            return redirect()
                ->route('pengajar.kuis.index', $quiz->course_id)
                ->with(
                    'error',
                    'Kuis tidak dapat dihapus karena sudah memiliki riwayat pengerjaan siswa.'
                );
        }

        DB::transaction(function () use ($quiz) {

            $questionIds = DB::table('questions')
                ->where('quiz_id', $quiz->id)
                ->pluck('id');

            if ($questionIds->isNotEmpty()) {

                DB::table('question_options')
                    ->whereIn('question_id', $questionIds)
                    ->delete();

                DB::table('questions')
                    ->whereIn('id', $questionIds)
                    ->delete();
            }

            DB::table('quizzes')
                ->where('id', $quiz->id)
                ->delete();
        });

        return redirect()
            ->route('pengajar.kuis.index', $quiz->course_id)
            ->with('success', 'Kuis berhasil dihapus.');
    }

    // =====================================
    // PUBLIKASI KUIS
    // =====================================

    public function togglePublish($id)
    {
        $this->pastikanPengajar();

        $quiz = $this->cariKuis($id);

        // Jika kuis sudah dipublikasikan,
        // pengajar dapat membatalkan publikasinya.
        if ($quiz->is_published) {

            DB::table('quizzes')
                ->where('id', $quiz->id)
                ->update([
                    'is_published' => 0,
                    'updated_at' => now(),
                ]);

            return redirect()
                ->route('pengajar.kuis.index', $quiz->course_id)
                ->with('success', 'Publikasi kuis berhasil dibatalkan.');
        }

        // Ambil seluruh pertanyaan kuis
        $questions = DB::table('questions')
            ->where('quiz_id', $quiz->id)
            ->get();

        // Kuis wajib memiliki minimal satu pertanyaan
        if ($questions->isEmpty()) {
            return redirect()
                ->route('pengajar.kuis.index', $quiz->course_id)
                ->with(
                    'error',
                    'Kuis belum dapat dipublikasikan. Tambahkan minimal satu pertanyaan terlebih dahulu.'
                );
        }

        // Periksa pilihan jawaban setiap pertanyaan
        foreach ($questions as $question) {

            $options = DB::table('question_options')
                ->where('question_id', $question->id)
                ->orderBy('option_label')
                ->get();

            // Pastikan terdapat empat pilihan A, B, C, dan D
            $labels = $options->pluck('option_label')->all();

            sort($labels);

            if ($labels !== ['A', 'B', 'C', 'D']) {
                return redirect()
                    ->route('pengajar.kuis.index', $quiz->course_id)
                    ->with(
                        'error',
                        'Kuis belum dapat dipublikasikan. Setiap pertanyaan wajib memiliki pilihan jawaban A, B, C, dan D.'
                    );
            }

            // Pastikan tepat satu jawaban benar
            $correctCount = $options->where('is_correct', 1)->count();

            if ($correctCount !== 1) {
                return redirect()
                    ->route('pengajar.kuis.index', $quiz->course_id)
                    ->with(
                        'error',
                        'Kuis belum dapat dipublikasikan. Setiap pertanyaan wajib memiliki tepat satu jawaban benar.'
                    );
            }
        }

        // Jika semua pemeriksaan berhasil, publikasikan kuis
        DB::table('quizzes')
            ->where('id', $quiz->id)
            ->update([
                'is_published' => 1,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('pengajar.kuis.index', $quiz->course_id)
            ->with(
                'success',
                'Kuis berhasil dipublikasikan dan siap dikerjakan siswa.'
            );
    }
}
