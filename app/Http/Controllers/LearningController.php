<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LearningController extends Controller
{
    // Menampilkan Ruang Belajar
    public function show($slug)
    {
        $user = Auth::user();

        // Ambil data kursus
        $kursus = DB::table('courses')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        abort_if(!$kursus, 404);

        // Pastikan pengguna adalah siswa
        abort_unless($user->role === 'siswa', 403);

        // Pastikan siswa sudah terdaftar
        $terdaftar = DB::table('enrollments')
            ->where('user_id', $user->id)
            ->where('course_id', $kursus->id)
            ->whereIn('status', ['aktif', 'selesai'])
            ->exists();

        abort_unless($terdaftar, 403);

        // Ambil daftar modul
        $modul = DB::table('modules')
            ->where('course_id', $kursus->id)
            ->orderBy('order')
            ->get();

        // Ambil ID modul yang sudah selesai
        $modulSelesai = DB::table('learning_progress')
            ->where('user_id', $user->id)
            ->whereIn('module_id', $modul->pluck('id'))
            ->where('is_completed', true)
            ->pluck('module_id')
            ->toArray();

        // Hitung progres belajar
        $totalModul = $modul->count();
        $totalSelesai = count($modulSelesai);

        $persentase = $totalModul > 0
            ? round(($totalSelesai / $totalModul) * 100)
            : 0;

        return view('learning.show', compact(
            'kursus',
            'modul',
            'modulSelesai',
            'totalModul',
            'totalSelesai',
            'persentase'
        ));
    }


    // Menandai materi sebagai selesai
    public function complete($slug, $moduleId)
    {
        $user = Auth::user();

        // Cari kursus
        $kursus = DB::table('courses')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        abort_if(!$kursus, 404);

        // Pastikan pengguna adalah siswa
        abort_unless($user->role === 'siswa', 403);

        // Pastikan siswa terdaftar pada kursus
        $terdaftar = DB::table('enrollments')
            ->where('user_id', $user->id)
            ->where('course_id', $kursus->id)
            ->whereIn('status', ['aktif', 'selesai'])
            ->exists();

        abort_unless($terdaftar, 403);

        // Pastikan modul termasuk dalam kursus tersebut
        $modul = DB::table('modules')
            ->where('id', $moduleId)
            ->where('course_id', $kursus->id)
            ->first();

        abort_if(!$modul, 404);

        // Periksa apakah progres sudah pernah dibuat
        $progres = DB::table('learning_progress')
            ->where('user_id', $user->id)
            ->where('module_id', $modul->id)
            ->first();

        if ($progres) {

            // Perbarui progres yang sudah ada
            DB::table('learning_progress')
                ->where('id', $progres->id)
                ->update([
                    'is_completed' => true,
                    'completed_at' => $progres->completed_at ?? now(),
                    'updated_at' => now(),
                ]);

        } else {

            // Simpan progres baru
            DB::table('learning_progress')->insert([
                'user_id' => $user->id,
                'module_id' => $modul->id,
                'is_completed' => true,
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Periksa apakah siswa sudah memenuhi syarat sertifikat
        $sertifikatTerbit = $this->terbitkanSertifikatJikaMemenuhi(
            $user->id,
            $kursus->id
        );

        $pesan = $sertifikatTerbit
            ? 'Selamat! Materi selesai dan sertifikat kursus berhasil diterbitkan.'
            : 'Selamat! Materi berhasil diselesaikan.';

        return redirect()
            ->route('learning.show', $slug)
            ->with('success', $pesan);
    }


    // Memeriksa persyaratan dan menerbitkan sertifikat
    private function terbitkanSertifikatJikaMemenuhi($userId, $courseId)
    {
        // Ambil seluruh modul kursus
        $totalModul = DB::table('modules')
            ->where('course_id', $courseId)
            ->count();

        // Pastikan kursus memiliki modul
        if ($totalModul === 0) {
            return false;
        }

        // Hitung modul yang sudah diselesaikan siswa
        $totalSelesai = DB::table('learning_progress')
            ->join('modules', 'learning_progress.module_id', '=', 'modules.id')
            ->where('learning_progress.user_id', $userId)
            ->where('modules.course_id', $courseId)
            ->where('learning_progress.is_completed', true)
            ->distinct('modules.id')
            ->count('modules.id');

        // Semua modul harus selesai
        if ($totalSelesai < $totalModul) {
            return false;
        }

        // Periksa apakah siswa sudah lulus kuis kursus
        $lulusKuis = DB::table('quiz_attempts')
            ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
            ->where('quiz_attempts.user_id', $userId)
            ->where('quizzes.course_id', $courseId)
            ->where('quiz_attempts.is_passed', true)
            ->exists();

        if (!$lulusKuis) {
            return false;
        }

        // Periksa apakah sertifikat sudah pernah diterbitkan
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

        // Simpan sertifikat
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
