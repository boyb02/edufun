<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    // Menampilkan daftar sertifikat siswa
    public function index()
    {
        $sertifikat = DB::table('certificates')
            ->join(
                'courses',
                'certificates.course_id',
                '=',
                'courses.id'
            )
            ->where('certificates.user_id', Auth::id())
            ->select(
                'certificates.id',
                'certificates.certificate_number',
                'certificates.file_path',
                'certificates.issued_at',
                'courses.title as course_title'
            )
            ->orderByDesc('certificates.issued_at')
            ->get();

        return view('certificates.index', compact('sertifikat'));
    }

    // Mengunduh sertifikat dalam format PDF
    public function download($id)
    {
        $sertifikat = DB::table('certificates')
            ->join(
                'courses',
                'certificates.course_id',
                '=',
                'courses.id'
            )
            ->join(
                'users',
                'certificates.user_id',
                '=',
                'users.id'
            )
            ->where('certificates.id', $id)
            ->where('certificates.user_id', Auth::id())
            ->select(
                'certificates.id',
                'certificates.certificate_number',
                'certificates.issued_at',
                'courses.title as course_title',
                'users.name as student_name'
            )
            ->first();

        if (!$sertifikat) {
            abort(404, 'Sertifikat tidak ditemukan.');
        }

        $pdf = Pdf::loadView(
            'certificates.pdf',
            compact('sertifikat')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'Sertifikat-EduFun-' . $sertifikat->certificate_number . '.pdf'
        );
    }
}
