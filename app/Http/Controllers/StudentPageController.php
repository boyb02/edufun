<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentPageController extends Controller
{
    // HALAMAN KURSUS SAYA
    public function kursusSaya()
    {
        $userId = Auth::id();

        $kursusSaya = DB::table('enrollments')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->where('enrollments.user_id', $userId)
            ->whereIn('enrollments.status', ['aktif', 'selesai'])
            ->select(
                'courses.id',
                'courses.title',
                'courses.slug',
                'courses.description',
                'enrollments.status',
                'enrollments.enrolled_at'
            )
            ->get();

        foreach ($kursusSaya as $kursus) {
            $kursus->total_modul = DB::table('modules')
                ->where('course_id', $kursus->id)
                ->count();

            $kursus->modul_selesai = DB::table('learning_progress')
                ->join('modules', 'learning_progress.module_id', '=', 'modules.id')
                ->where('learning_progress.user_id', $userId)
                ->where('modules.course_id', $kursus->id)
                ->where('learning_progress.is_completed', true)
                ->distinct()
                ->count('learning_progress.module_id');

            $kursus->persentase = $kursus->total_modul > 0
                ? round(($kursus->modul_selesai / $kursus->total_modul) * 100)
                : 0;
        }

        return view('dashboard.kursus-saya', compact('kursusSaya'));
    }


    // HALAMAN JADWAL BELAJAR
    public function jadwalBelajar()
    {
        $userId = Auth::id();

        // Riwayat materi yang sudah diselesaikan
        $aktivitas = DB::table('learning_progress')
            ->join('modules', 'learning_progress.module_id', '=', 'modules.id')
            ->join('courses', 'modules.course_id', '=', 'courses.id')
            ->where('learning_progress.user_id', $userId)
            ->where('learning_progress.is_completed', true)
            ->select(
                'modules.title as nama_modul',
                'courses.title as nama_kursus',
                'modules.duration',
                'learning_progress.completed_at'
            )
            ->orderByDesc('learning_progress.completed_at')
            ->get();

        // Total materi selesai
        $totalSelesai = $aktivitas->count();

        // Total menit belajar dari materi selesai
        $totalMenit = $aktivitas->sum('duration');

        // Total jam belajar
        $jamBelajar = round($totalMenit / 60, 1);

        // Aktivitas berdasarkan tanggal
        $aktivitasHarian = $aktivitas->groupBy(function ($item) {
            return $item->completed_at
                ? date('Y-m-d', strtotime($item->completed_at))
                : 'Tanggal tidak tersedia';
        });

        return view('dashboard.jadwal-belajar', compact(
            'aktivitas',
            'aktivitasHarian',
            'totalSelesai',
            'jamBelajar'
        ));
    }
}