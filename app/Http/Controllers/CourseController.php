<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function show($slug)
    {
        // Mengambil informasi kursus
        $kursus = DB::table('courses')
            ->join('categories', 'courses.category_id', '=', 'categories.id')
            ->join('users', 'courses.instructor_id', '=', 'users.id')
            ->where('courses.slug', $slug)
            ->where('courses.is_published', true)
            ->select(
                'courses.id',
                'courses.title',
                'courses.slug',
                'courses.description',
                'courses.thumbnail',
                'courses.level',
                'courses.duration',
                'courses.price',
                'courses.badge',
                'categories.name as kategori',
                'categories.icon as ikon_kategori',
                'users.name as nama_pengajar'
            )
            ->first();

        // Jika kursus tidak ditemukan
        abort_if(!$kursus, 404);

        // Mengambil daftar modul
        $modul = DB::table('modules')
            ->where('course_id', $kursus->id)
            ->orderBy('order')
            ->get();

        // Memeriksa pendaftaran siswa
        $sudahTerdaftar = false;

        if (Auth::check()) {
            $sudahTerdaftar = DB::table('enrollments')
                ->where('user_id', Auth::id())
                ->where('course_id', $kursus->id)
                ->whereIn('status', ['aktif', 'selesai'])
                ->exists();
        }

        return view('kursus.detail', compact(
            'kursus',
            'modul',
            'sudahTerdaftar'
        ));
    }
}
