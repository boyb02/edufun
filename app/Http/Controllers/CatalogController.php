<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CatalogController extends Controller
{
    public function index()
    {
        // Mengambil seluruh kursus yang sudah dipublikasikan
        $kursus = DB::table('courses')
            ->join('categories', 'courses.category_id', '=', 'categories.id')
            ->join('users', 'courses.instructor_id', '=', 'users.id')
            ->where('courses.is_published', true)
            ->select(
                'courses.id',
                'courses.category_id',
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
            ->latest('courses.created_at')
            ->paginate(9);

        // Mengambil daftar kategori untuk filter
        $kategori = DB::table('categories')
            ->orderBy('name')
            ->get();

        return view('kursus.index', compact('kursus', 'kategori'));
    }
}
