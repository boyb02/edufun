<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InstructorCourseController extends Controller
{
    // Memastikan pengguna adalah pengajar
    private function pastikanPengajar()
    {
        abort_unless(Auth::user()->role === 'pengajar', 403);
    }

    // Mengambil kursus milik pengajar yang sedang login
    private function cariKursus($id)
    {
        $kursus = DB::table('courses')
            ->where('id', $id)
            ->where('instructor_id', Auth::id())
            ->first();

        abort_if(!$kursus, 404);

        return $kursus;
    }

    // Menampilkan daftar kursus
    public function index()
    {
        $this->pastikanPengajar();

        $kursus = DB::table('courses')
            ->join('categories', 'courses.category_id', '=', 'categories.id')
            ->where('courses.instructor_id', Auth::id())
            ->select(
                'courses.*',
                'categories.name as kategori'
            )
            ->orderByDesc('courses.created_at')
            ->get();

        return view('pengajar.kursus.index', compact('kursus'));
    }

    // Menampilkan form tambah kursus
    public function create()
    {
        $this->pastikanPengajar();

        $kategori = DB::table('categories')
            ->orderBy('name')
            ->get();

        return view('pengajar.kursus.create', compact('kategori'));
    }

    // Menyimpan kursus baru
    public function store(Request $request)
    {
        $this->pastikanPengajar();

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'level' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'badge' => ['nullable', 'string', 'max:100'],
        ]);

        $slugDasar = Str::slug($validated['title']);
        $slug = $slugDasar;
        $nomor = 1;

        while (DB::table('courses')->where('slug', $slug)->exists()) {
            $slug = $slugDasar . '-' . $nomor;
            $nomor++;
        }

        DB::table('courses')->insert([
            'category_id' => $validated['category_id'],
            'instructor_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'level' => $validated['level'],
            'duration' => $validated['duration'],
            'price' => $validated['price'],
            'badge' => $validated['badge'] ?? null,
            'thumbnail' => null,
            'is_published' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('pengajar.kursus.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    // Menampilkan form edit kursus
    public function edit($id)
    {
        $this->pastikanPengajar();

        // Mengambil data kursus
        $course = $this->cariKursus($id);

        // Mengambil daftar kategori
        $categories = DB::table('categories')
            ->orderBy('name')
            ->get();

        // Mengirim variabel sesuai dengan edit.blade.php
        return view(
            'pengajar.kursus.edit',
            compact('course', 'categories')
        );
    }

    // Memperbarui kursus
    public function update(Request $request, $id)
    {
        $this->pastikanPengajar();

        $this->cariKursus($id);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'level' => ['required', 'string', 'max:100'],
            'duration' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'badge' => ['nullable', 'string', 'max:100'],
        ]);

        $slugDasar = Str::slug($validated['title']);
        $slug = $slugDasar;
        $nomor = 1;

        while (
            DB::table('courses')
                ->where('slug', $slug)
                ->where('id', '!=', $id)
                ->exists()
        ) {
            $slug = $slugDasar . '-' . $nomor;
            $nomor++;
        }

        DB::table('courses')
            ->where('id', $id)
            ->where('instructor_id', Auth::id())
            ->update([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'],
                'level' => $validated['level'],
                'duration' => $validated['duration'],
                'price' => $validated['price'],
                'badge' => $validated['badge'] ?? null,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('pengajar.kursus.index')
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    // Menghapus kursus
    public function destroy($id)
    {
        $this->pastikanPengajar();

        $this->cariKursus($id);

        DB::table('courses')
            ->where('id', $id)
            ->where('instructor_id', Auth::id())
            ->delete();

        return redirect()
            ->route('pengajar.kursus.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }

    // Mengubah status publikasi kursus
    public function togglePublish($id)
    {
        $this->pastikanPengajar();

        $kursus = $this->cariKursus($id);

        DB::table('courses')
            ->where('id', $id)
            ->where('instructor_id', Auth::id())
            ->update([
                'is_published' => !$kursus->is_published,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Status publikasi kursus berhasil diperbarui.'
        );
    }
}
