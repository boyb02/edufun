<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function siswa()
    {
        $userId = Auth::id();

        // 1. Jumlah kursus yang diikuti siswa
        $totalKursus = DB::table('enrollments')
            ->where('user_id', $userId)
            ->whereIn('status', ['aktif', 'selesai'])
            ->count();

        // 2. Jumlah sertifikat siswa
        $totalSertifikat = DB::table('certificates')
            ->where('user_id', $userId)
            ->count();

        // 3. Ambil modul selesai yang unik
        $modulSelesaiUnik = DB::table('learning_progress')
            ->select('module_id')
            ->where('user_id', $userId)
            ->where('is_completed', true)
            ->groupBy('module_id');

        // Hitung estimasi jam belajar
        $totalMenit = DB::table('modules')
            ->joinSub($modulSelesaiUnik, 'progres', function ($join) {
                $join->on('modules.id', '=', 'progres.module_id');
            })
            ->sum('modules.duration');

        $jamBelajar = round($totalMenit / 60, 1);

        // 4. Mengambil daftar kursus yang diikuti siswa
        $kursusSaya = DB::table('enrollments')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->where('enrollments.user_id', $userId)
            ->whereIn('enrollments.status', ['aktif', 'selesai'])
            ->select(
                'courses.id',
                'courses.title',
                'courses.slug',
                'courses.thumbnail',
                'enrollments.status'
            )
            ->latest('enrollments.enrolled_at')
            ->get();

        // 5. Menghitung progres setiap kursus
        foreach ($kursusSaya as $kursus) {

            $totalModul = DB::table('modules')
                ->where('course_id', $kursus->id)
                ->count();

            $modulSelesai = DB::table('learning_progress')
                ->join('modules', 'learning_progress.module_id', '=', 'modules.id')
                ->where('learning_progress.user_id', $userId)
                ->where('modules.course_id', $kursus->id)
                ->where('learning_progress.is_completed', true)
                ->distinct('learning_progress.module_id')
                ->count('learning_progress.module_id');

            $kursus->total_modul = $totalModul;
            $kursus->modul_selesai = $modulSelesai;

            $kursus->persentase = $totalModul > 0
                ? round(($modulSelesai / $totalModul) * 100)
                : 0;
        }

        return view('dashboard.siswa', compact(
            'totalKursus',
            'totalSertifikat',
            'jamBelajar',
            'kursusSaya'
        ));
    }
}
