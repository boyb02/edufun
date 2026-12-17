<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function store($slug)
    {
        $kursus = DB::table('courses')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        abort_if(!$kursus, 404);

        if (Auth::user()->role !== 'siswa') {
            return back()->with('error', 'Hanya siswa yang dapat mendaftar kursus.');
        }

        $sudahTerdaftar = DB::table('enrollments')
            ->where('user_id', Auth::id())
            ->where('course_id', $kursus->id)
            ->exists();

        if ($sudahTerdaftar) {
            return redirect()
                ->route('kursus.show', $slug)
                ->with('success', 'Kamu sudah terdaftar pada kursus ini.');
        }

        DB::table('enrollments')->insert([
            'user_id' => Auth::id(),
            'course_id' => $kursus->id,
            'status' => 'aktif',
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('kursus.show', $slug)
            ->with('success', 'Pendaftaran kursus berhasil!');
    }
}
