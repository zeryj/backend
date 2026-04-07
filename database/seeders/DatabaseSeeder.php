<?php

namespace Database\Seeders;

use App\Models\Aspirasi;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       $users = [
            [
                'id' => 1,
                'username' => 'Inomata Taiki',
                'email' => 'ahmad@sekolah.sch.id',
                'kelas' => 'XII RPL 2',
                'nis' => 12345,
                'role' => 'admin',
                'password' => Hash::make('hashed_password_123'),
                'created_at' => '2024-01-01 08:00:00',
            ],
            [
                'id' => 2,
                'username' => 'Rizky Wahyu Hidaya',
                'email' => 'wahyoee@gmail.com',
                'kelas' => 'XII RPL 2',
                'nis' => 67890,
                'role' => 'student',
                'password' => Hash::make('hashed_password_456'),
                'created_at' => '2024-01-02 09:00:00',
            ],
            [
                'id' => 3,
                'username' => 'Chinatsu Kano',
                'email' => 'chinatsu@gmail.com',
                'kelas' => '',
                'nis' => null,
                'role' => 'admin',
                'password' => Hash::make('chinatsu123'),
                'created_at' => '2024-01-02 09:00:00',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // 2. Seed Categories
        $categories = [
            ['id' => 1, 'nama_kategori' => 'Fasilitas'],
            ['id' => 2, 'nama_kategori' => 'Kurikulum'],
            ['id' => 3, 'nama_kategori' => 'Kebersihan'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // 3. Seed Aspirasi
        $aspirasis = [
            [
                'id' => 1,
                'title' => 'AC Kelas Rusak',
                'id_user' => 2,
                'deskripsi' => 'AC di kelas XII-IPA 1 bocor dan tidak dingin.',
                'foto' => null,
                'lokasi' => 'Ruang Kelas XII-IPA 1',
                'category_id' => 1,
                'status' => 'Completed',
                'created_at' => '2024-02-10 10:00:00',
            ],
            [
                'id' => 2,
                'title' => 'Kurang Buku Perpustakaan',
                'id_user' => 2,
                'deskripsi' => 'Buku referensi untuk UTBK masih sangat minim.',
                'foto' => null,
                'lokasi' => 'Perpustakaan',
                'category_id' => 2,
                'status' => 'InProgress',
                'created_at' => '2024-02-11 11:00:00',
            ],
            [
                'id' => 3,
                'title' => 'Sampah Menumpuk di Kantin',
                'id_user' => 2,
                'deskripsi' => 'Tempat sampah di area kantin belakang penuh.',
                'foto' => null,
                'lokasi' => 'Kantin Belakang',
                'category_id' => 3,
                'status' => 'Pending',
                'created_at' => '2024-02-12 12:00:00',
            ],
            [
                'id' => 4,
                'title' => 'Request Lomba E-Sport',
                'id_user' => 2,
                'deskripsi' => 'Siswa ingin ada perlombaan game saat classmeeting.',
                'foto' => null,
                'lokasi' => 'Aula',
                'category_id' => 2,
                'status' => 'Rejected',
                'created_at' => '2024-02-13 13:00:00',
            ],
            [
                'id' => 5,
                'title' => 'Air Keran Mati',
                'id_user' => 2,
                'deskripsi' => 'Keran air di lab tidak mengalir.',
                'foto' => 'AirKeran.jpeg',
                'lokasi' => 'Lab RPS RPL A',
                'category_id' => 1,
                'status' => 'InProgress',
                'created_at' => '2024-02-13 13:00:00',
            ],
            [
                'id' => 6,
                'title' => 'Tes Aspirasi Salah',
                'id_user' => 2,
                'deskripsi' => 'Cuma coba-coba kirim.',
                'foto' => 'test.jpg',
                'lokasi' => 'Lab Komputer',
                'category_id' => 1,
                'status' => 'Pending',
                'deleted_by' => 1,
                'deleted_at' => '2024-02-15 10:00:00',
                'created_at' => '2024-02-15 09:00:00',
            ],
            [
                'id' => 7,
                'title' => 'Draft Ide Kantin Sehat',
                'id_user' => 2,
                'deskripsi' => 'Rencana usulan menu baru.',
                'foto' => null,
                'lokasi' => 'Kantin',
                'category_id' => 1,
                'status' => 'Draft',
                'updated_at' => '2024-02-16 11:00:00',
                'created_at' => '2024-02-16 10:00:00',
            ],
            [
                'id' => 8,
                'title' => 'Draft Ide Kantin Sehat (Copy)',
                'id_user' => 2,
                'deskripsi' => 'Rencana usulan menu baru.',
                'foto' => null,
                'lokasi' => 'Kantin',
                'category_id' => 1,
                'status' => 'Draft',
                'updated_at' => '2024-02-16 11:00:00',
                'created_at' => '2024-02-16 10:00:00',
            ],
        ];

        foreach ($aspirasis as $asp) {
            Aspirasi::create($asp);
        }

        // 4. Seed Feedback
        $feedbacks = [
            [
                'aspirasi_id' => 1,
                'id_user' => 1,
                'keterangan' => 'Teknisi sudah memperbaiki AC, silakan dicek kembali.',
                'created_at' => '2024-02-11 09:00:00',
            ],
            [
                'aspirasi_id' => 4,
                'id_user' => 1,
                'keterangan' => 'Maaf, fokus classmeeting tahun ini hanya pada olahraga fisik.',
                'created_at' => '2024-02-14 08:00:00',
            ],
            [
                'aspirasi_id' => 5,
                'id_user' => 1,
                'keterangan' => 'Keran sedang diperiksa oleh petugas maintenance.',
                'created_at' => '2024-02-14 08:30:00',
            ],
        ];

        foreach ($feedbacks as $fb) {
            Feedback::create($fb);
        }
    }
}
