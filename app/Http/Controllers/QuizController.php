<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QuizController extends Controller
{
    // 1. Daftar kuis berdasarkan kursus
    public function index($slug)
    {
        $kursus = DB::table('courses')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        abort_if(!$kursus, 404);

        $terdaftar = DB::table('enrollments')
            ->where('user_id', Auth::id())
            ->where('course_id', $kursus->id)
            ->whereIn('status', ['aktif', 'selesai'])
            ->exists();

        abort_unless($terdaftar, 403);

        $kuis = DB::table('quizzes')
            ->where('course_id', $kursus->id)
            ->where('is_published', true)
            ->orderBy('id')
            ->get();

        return view('quiz.index', compact('kursus', 'kuis'));
    }


    // 2. Halaman pengerjaan kuis
    public function show($quizId)
    {
        $kuis = DB::table('quizzes')
            ->where('id', $quizId)
            ->where('is_published', true)
            ->first();

        abort_if(!$kuis, 404);

        $terdaftar = DB::table('enrollments')
            ->where('user_id', Auth::id())
            ->where('course_id', $kuis->course_id)
            ->whereIn('status', ['aktif', 'selesai'])
            ->exists();

        abort_unless($terdaftar, 403);

        $soal = DB::table('questions')
            ->where('quiz_id', $kuis->id)
            ->orderBy('order')
            ->get();

        foreach ($soal as $item) {
            $item->pilihan = DB::table('question_options')
                ->where('question_id', $item->id)
                ->orderBy('option_label')
                ->get();
        }

        return view('quiz.show', compact('kuis', 'soal'));
    }


    // 3. Mengirim dan memeriksa jawaban
    public function submit(Request $request, $quizId)
    {
        $kuis = DB::table('quizzes')
            ->where('id', $quizId)
            ->where('is_published', true)
            ->first();

        abort_if(!$kuis, 404);

        $terdaftar = DB::table('enrollments')
            ->where('user_id', Auth::id())
            ->where('course_id', $kuis->course_id)
            ->whereIn('status', ['aktif', 'selesai'])
            ->exists();

        abort_unless($terdaftar, 403);

        $soal = DB::table('questions')
            ->where('quiz_id', $kuis->id)
            ->get();

        abort_if($soal->isEmpty(), 422, 'Kuis belum memiliki soal.');

        $jawabanSiswa = $request->input('answers', []);

        $attemptId = DB::transaction(function () use (
            $kuis,
            $soal,
            $jawabanSiswa
        ) {
            $attemptId = DB::table('quiz_attempts')->insertGetId([
                'quiz_id' => $kuis->id,
                'user_id' => Auth::id(),
                'score' => 0,
                'is_passed' => false,
                'started_at' => now(),
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $totalPoin = 0;
            $poinBenar = 0;

            foreach ($soal as $item) {
                $totalPoin += $item->points;

                $pilihanId = $jawabanSiswa[$item->id] ?? null;

                $pilihan = null;

                if ($pilihanId) {
                    $pilihan = DB::table('question_options')
                        ->where('id', $pilihanId)
                        ->where('question_id', $item->id)
                        ->first();
                }

                if ($pilihan && $pilihan->is_correct) {
                    $poinBenar += $item->points;
                }

                DB::table('quiz_answers')->insert([
                    'quiz_attempt_id' => $attemptId,
                    'question_id' => $item->id,
                    'question_option_id' => $pilihan->id ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $nilai = $totalPoin > 0
                ? round(($poinBenar / $totalPoin) * 100)
                : 0;

            DB::table('quiz_attempts')
                ->where('id', $attemptId)
                ->update([
                    'score' => $nilai,
                    'is_passed' => $nilai >= $kuis->passing_score,
                    'updated_at' => now(),
                ]);

            return $attemptId;
        });

        // Periksa dan terbitkan sertifikat jika persyaratan terpenuhi
        $this->terbitkanSertifikatJikaMemenuhi(
            Auth::id(),
            $kuis->course_id
        );

        return redirect()
            ->route('quizzes.result', ['attemptId' => $attemptId]);
    }


    // 4. Halaman hasil dan pembahasan kuis
    public function result($attemptId)
    {
        // Ambil data hasil pengerjaan
        $hasil = DB::table('quiz_attempts')
            ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
            ->where('quiz_attempts.id', $attemptId)
            ->where('quiz_attempts.user_id', Auth::id())
            ->select(
                'quiz_attempts.*',
                'quizzes.title',
                'quizzes.passing_score'
            )
            ->first();

        abort_if(!$hasil, 404);

        // Ambil soal, jawaban siswa, dan kunci jawaban
        $detailSoal = DB::table('questions')
            ->where('questions.quiz_id', $hasil->quiz_id)

            ->leftJoin('quiz_answers', function ($join) use ($attemptId) {
                $join->on(
                    'questions.id',
                    '=',
                    'quiz_answers.question_id'
                )->where(
                    'quiz_answers.quiz_attempt_id',
                    '=',
                    $attemptId
                );
            })

            ->leftJoin(
                'question_options as jawaban_siswa',
                'quiz_answers.question_option_id',
                '=',
                'jawaban_siswa.id'
            )

            ->leftJoin('question_options as jawaban_benar', function ($join) {
                $join->on(
                    'questions.id',
                    '=',
                    'jawaban_benar.question_id'
                )->where(
                    'jawaban_benar.is_correct',
                    '=',
                    1
                );
            })

            ->select(
                'questions.id',
                'questions.question_text',
                'questions.points',
                'questions.order',
                'jawaban_siswa.option_label as pilihan_siswa',
                'jawaban_siswa.option_text as teks_jawaban_siswa',
                'jawaban_benar.option_label as pilihan_benar',
                'jawaban_benar.option_text as teks_jawaban_benar',
                'jawaban_siswa.is_correct'
            )

            ->orderBy('questions.order')
            ->get();

        // Menghitung jumlah soal dan jawaban
        $totalSoal = $detailSoal->count();

        $jumlahBenar = $detailSoal
            ->where('is_correct', 1)
            ->count();

        $jumlahSalah = $totalSoal - $jumlahBenar;

        return view('quiz.result', compact(
            'hasil',
            'detailSoal',
            'totalSoal',
            'jumlahBenar',
            'jumlahSalah'
        ));
    }


    // 5. Memeriksa persyaratan dan menerbitkan sertifikat
    private function terbitkanSertifikatJikaMemenuhi($userId, $courseId)
    {
        // Hitung seluruh modul kursus
        $totalModul = DB::table('modules')
            ->where('course_id', $courseId)
            ->count();

        if ($totalModul === 0) {
            return false;
        }

        // Hitung modul yang sudah diselesaikan siswa
        $totalSelesai = DB::table('learning_progress')
            ->join(
                'modules',
                'learning_progress.module_id',
                '=',
                'modules.id'
            )
            ->where('learning_progress.user_id', $userId)
            ->where('modules.course_id', $courseId)
            ->where('learning_progress.is_completed', true)
            ->distinct()
            ->count('modules.id');

        if ($totalSelesai < $totalModul) {
            return false;
        }

        // Periksa apakah siswa sudah lulus kuis
        $lulusKuis = DB::table('quiz_attempts')
            ->join(
                'quizzes',
                'quiz_attempts.quiz_id',
                '=',
                'quizzes.id'
            )
            ->where('quiz_attempts.user_id', $userId)
            ->where('quizzes.course_id', $courseId)
            ->where('quiz_attempts.is_passed', true)
            ->exists();

        if (!$lulusKuis) {
            return false;
        }

        // Hindari penerbitan sertifikat ganda
        $sertifikatAda = DB::table('certificates')
            ->where('user_id', $userId)
            ->where('course_id', $courseId)
            ->exists();

        if ($sertifikatAda) {
            return false;
        }

        // Buat nomor sertifikat unik
        $nomorSertifikat = 'EDF-'
            . now()->format('Ymd')
            . '-'
            . strtoupper(Str::random(8));

        // Simpan sertifikat ke database
        DB::table('certificates')->insert([
            'user_id' => $userId,
            'course_id' => $courseId,
            'certificate_number' => $nomorSertifikat,
            'file_path' => null,
            'issued_at' => now(),
        ]);

        return true;
    }
}
