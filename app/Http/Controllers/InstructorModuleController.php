<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InstructorModuleController extends Controller
{
    // Memastikan pengguna adalah pengajar
    private function pastikanPengajar()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'pengajar',
            403
        );
    }

    // Menampilkan daftar kursus milik pengajar
    public function courses()
    {
        $this->pastikanPengajar();

        $courses = DB::table('courses')
            ->where('instructor_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('pengajar.modul.courses', compact('courses'));
    }

    // Mengambil kursus milik pengajar
    private function cariKursus($courseId)
    {
        $course = DB::table('courses')
            ->where('id', $courseId)
            ->where('instructor_id', Auth::id())
            ->first();

        abort_if(!$course, 404);

        return $course;
    }

    // Mengambil modul dari kursus milik pengajar
    private function cariModul($id)
    {
        $module = DB::table('modules')
            ->join(
                'courses',
                'modules.course_id',
                '=',
                'courses.id'
            )
            ->where('modules.id', $id)
            ->where('courses.instructor_id', Auth::id())
            ->select('modules.*')
            ->first();

        abort_if(!$module, 404);

        return $module;
    }

    // Menampilkan daftar modul dalam satu kursus
    public function index($courseId)
    {
        $this->pastikanPengajar();

        $course = $this->cariKursus($courseId);

        $modules = DB::table('modules')
            ->where('course_id', $courseId)
            ->orderBy('order')
            ->get();

        return view(
            'pengajar.modul.index',
            compact('course', 'modules')
        );
    }

    // Menampilkan form tambah modul
    public function create($courseId)
    {
        $this->pastikanPengajar();

        $course = $this->cariKursus($courseId);

        return view(
            'pengajar.modul.create',
            compact('course')
        );
    }

    // Menyimpan modul baru
    public function store(Request $request, $courseId)
    {
        $this->pastikanPengajar();

        $this->cariKursus($courseId);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
        ]);

        $urutanTerakhir = DB::table('modules')
            ->where('course_id', $courseId)
            ->max('order');

        DB::table('modules')->insert([
            'course_id' => $courseId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'content' => $validated['content'],
            'video_url' => null,
            'file_path' => null,
            'duration' => $validated['duration'],
            'order' => ($urutanTerakhir ?? 0) + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('pengajar.modul.index', $courseId)
            ->with('success', 'Modul berhasil ditambahkan.');
    }

    // Menampilkan form edit modul
    public function edit($id)
    {
        $this->pastikanPengajar();

        $module = $this->cariModul($id);

        $course = $this->cariKursus($module->course_id);

        return view(
            'pengajar.modul.edit',
            compact('course', 'module')
        );
    }

    // Memperbarui modul
    public function update(Request $request, $id)
    {
        $this->pastikanPengajar();

        $module = $this->cariModul($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
        ]);

        DB::table('modules')
            ->where('id', $id)
            ->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'content' => $validated['content'],
                'duration' => $validated['duration'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('pengajar.modul.index', $module->course_id)
            ->with('success', 'Modul berhasil diperbarui.');
    }

    // Menghapus modul
    public function destroy($id)
    {
        $this->pastikanPengajar();

        $module = $this->cariModul($id);

        DB::table('modules')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('pengajar.modul.index', $module->course_id)
            ->with('success', 'Modul berhasil dihapus.');
    }
}
