<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class EduFunSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================
        // 1. MEMBUAT AKUN PENGAJAR
        // =====================================

        $pengajar = User::firstOrCreate(
            ['email' => 'pengajar@edufun.com'],
            [
                'name' => 'Pengajar EduFun',
                'password' => Hash::make('password123'),
                'role' => 'pengajar',
            ]
        );


        // =====================================
        // 2. MENGAMBIL / MEMBUAT AKUN SISWA
        // =====================================

        $siswa = User::where('role', 'siswa')->first();

        if (!$siswa) {
            $siswa = User::create([
                'name' => 'Siswa Demo',
                'email' => 'siswa@edufun.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
            ]);
        }


        // =====================================
        // 3. MEMBUAT KATEGORI KURSUS
        // =====================================

        $daftarKategori = [
            [
                'name' => 'Teknologi',
                'description' => 'Kursus seputar teknologi dan pemrograman.',
                'icon' => '💻',
            ],
            [
                'name' => 'Desain',
                'description' => 'Kursus desain grafis dan UI/UX.',
                'icon' => '🎨',
            ],
            [
                'name' => 'Bisnis',
                'description' => 'Kursus bisnis dan kewirausahaan.',
                'icon' => '💼',
            ],
            [
                'name' => 'Bahasa',
                'description' => 'Kursus bahasa asing dan komunikasi.',
                'icon' => '🗣️',
            ],
        ];

        $kategoriIds = [];

        foreach ($daftarKategori as $kategori) {

            $id = DB::table('categories')
                ->where('name', $kategori['name'])
                ->value('id');

            if (!$id) {
                $id = DB::table('categories')->insertGetId([
                    ...$kategori,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $kategoriIds[$kategori['name']] = $id;
        }


        // =====================================
        // 4. MEMBUAT / MEMPERBARUI DATA KURSUS
        // =====================================

        $daftarKursus = [
            [
                'title' => 'UI/UX Design dari Nol',
                'slug' => 'ui-ux-design-dasar',
                'category_id' => $kategoriIds['Desain'],
                'description' => 'Pelajari dasar desain UI/UX, wireframe, prototyping, dan pengalaman pengguna.',
                'level' => 'Pemula',
                'duration' => 180,
                'price' => 149000,
                'badge' => 'Populer',
            ],
            [
                'title' => 'Web Development Modern',
                'slug' => 'dasar-pemrograman-web',
                'category_id' => $kategoriIds['Teknologi'],
                'description' => 'Belajar membangun website modern menggunakan HTML, CSS, dan JavaScript.',
                'level' => 'Pemula',
                'duration' => 240,
                'price' => 199000,
                'badge' => 'Terlaris',
            ],
            [
                'title' => 'Digital Marketing Dasar',
                'slug' => 'digital-marketing',
                'category_id' => $kategoriIds['Bisnis'],
                'description' => 'Pelajari strategi pemasaran digital, media sosial, dan analisis pasar.',
                'level' => 'Pemula',
                'duration' => 150,
                'price' => 129000,
                'badge' => 'Baru',
            ],
            [
                'title' => 'Bahasa Inggris Praktis',
                'slug' => 'bahasa-inggris-praktis',
                'category_id' => $kategoriIds['Bahasa'],
                'description' => 'Tingkatkan kemampuan bahasa Inggris untuk percakapan sehari-hari.',
                'level' => 'Pemula',
                'duration' => 180,
                'price' => 99000,
                'badge' => 'Favorit',
            ],
        ];

        $kursusIds = [];

        foreach ($daftarKursus as $kursus) {

            $slug = $kursus['slug'];

            DB::table('courses')->updateOrInsert(
                ['slug' => $slug],
                [
                    'category_id' => $kursus['category_id'],
                    'instructor_id' => $pengajar->id,
                    'title' => $kursus['title'],
                    'description' => $kursus['description'],
                    'level' => $kursus['level'],
                    'duration' => $kursus['duration'],
                    'price' => $kursus['price'],
                    'badge' => $kursus['badge'],
                    'is_published' => true,
                    'thumbnail' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $id = DB::table('courses')
                ->where('slug', $slug)
                ->value('id');

            $kursusIds[$slug] = $id;
        }


        // =====================================
        // 5. MEMBUAT MODUL PEMBELAJARAN
        // =====================================

        $daftarModul = [

            'dasar-pemrograman-web' => [
                ['title' => 'Pengenalan Website', 'duration' => 30],
                ['title' => 'Belajar HTML Dasar', 'duration' => 45],
                ['title' => 'Belajar CSS Dasar', 'duration' => 60],
            ],

            'ui-ux-design-dasar' => [
                ['title' => 'Pengenalan UI/UX', 'duration' => 30],
                ['title' => 'Prinsip Desain UI', 'duration' => 45],
                ['title' => 'Membuat Wireframe', 'duration' => 60],
            ],

            'digital-marketing' => [
                ['title' => 'Pengenalan Digital Marketing', 'duration' => 30],
                ['title' => 'Strategi Media Sosial', 'duration' => 45],
                ['title' => 'Analisis Pasar Digital', 'duration' => 45],
            ],

            'bahasa-inggris-praktis' => [
                ['title' => 'Pengenalan Bahasa Inggris', 'duration' => 30],
                ['title' => 'Percakapan Sehari-hari', 'duration' => 45],
                ['title' => 'Kosakata dan Tata Bahasa', 'duration' => 60],
            ],
        ];

        $modulPertama = [];

        foreach ($daftarModul as $slug => $modulList) {

            $courseId = $kursusIds[$slug];

            foreach ($modulList as $index => $modul) {

                $moduleId = DB::table('modules')
                    ->where('course_id', $courseId)
                    ->where('title', $modul['title'])
                    ->value('id');

                if (!$moduleId) {

                    $moduleId = DB::table('modules')->insertGetId([
                        'course_id' => $courseId,
                        'title' => $modul['title'],
                        'description' => 'Materi pembelajaran ' . $modul['title'],
                        'content' => 'Materi kursus EduFun: ' . $modul['title'],
                        'video_url' => null,
                        'file_path' => null,
                        'duration' => $modul['duration'],
                        'order' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($index === 0) {
                    $modulPertama[$slug] = [
                        'id' => $moduleId,
                        'duration' => $modul['duration'],
                    ];
                }
            }
        }


        // =====================================
        // 6. MENDAFTARKAN SISWA KE KURSUS
        // =====================================

        $kursusDiikuti = [
            'dasar-pemrograman-web',
            'ui-ux-design-dasar',
        ];

        foreach ($kursusDiikuti as $slug) {

            $courseId = $kursusIds[$slug];

            $sudahTerdaftar = DB::table('enrollments')
                ->where('user_id', $siswa->id)
                ->where('course_id', $courseId)
                ->exists();

            if (!$sudahTerdaftar) {

                DB::table('enrollments')->insert([
                    'user_id' => $siswa->id,
                    'course_id' => $courseId,
                    'status' => 'aktif',
                    'enrolled_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }


        // =====================================
        // 7. MEMBUAT CONTOH PROGRES BELAJAR
        // =====================================

        foreach ($kursusDiikuti as $slug) {

            $moduleId = $modulPertama[$slug]['id'];

            $sudahSelesai = DB::table('learning_progress')
                ->where('user_id', $siswa->id)
                ->where('module_id', $moduleId)
                ->exists();

            if (!$sudahSelesai) {

                DB::table('learning_progress')->insert([
                    'user_id' => $siswa->id,
                    'module_id' => $moduleId,
                    'is_completed' => true,
                    'completed_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

    }
}
