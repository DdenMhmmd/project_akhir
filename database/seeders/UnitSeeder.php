<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\Type;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        // Get all types for reference
        $types = Type::all()->keyBy('nama');

        $units = [
            [
                'kode' => 'U001',
                'nama' => 'Fakultas Seni',
                'jenis' => 'Akademik',
                'status' => 'Closed',
                'kapasitas' => 353,
                'lokasi' => 'Gedung A, Lantai 3',
                'petugas' => 'Dr. Sarah Wijaya',
                'kontak' => '081234567890'
            ],
            [
                'kode' => 'U002',
                'nama' => 'Dewan Perwakilan Mahasiswa',
                'jenis' => 'Kemahasiswaan',
                'status' => 'Open',
                'kapasitas' => 469,
                'lokasi' => 'Gedung Student Center, Lantai 2',
                'petugas' => 'Budi Santoso',
                'kontak' => '081234567891'
            ],
            [
                'kode' => 'U003',
                'nama' => 'Lapangan Kampus',
                'jenis' => 'Olahraga',
                'status' => 'Open',
                'kapasitas' => 385,
                'lokasi' => 'Area Olahraga Kampus',
                'petugas' => 'Ahmad Rizki',
                'kontak' => '081234567892'
            ],
            [
                'kode' => 'U004',
                'nama' => 'Fakultas Psikologi',
                'jenis' => 'Akademik',
                'status' => 'Open',
                'kapasitas' => 160,
                'lokasi' => 'Gedung B, Lantai 2-4',
                'petugas' => 'Prof. Maya Putri',
                'kontak' => '081234567893'
            ],
            [
                'kode' => 'U005',
                'nama' => 'Fakultas Teknik',
                'jenis' => 'Akademik',
                'status' => 'Open',
                'kapasitas' => 117,
                'lokasi' => 'Gedung Teknik, Lantai 1-5',
                'petugas' => 'Dr. Hendra Gunawan',
                'kontak' => '081234567894'
            ],
            [
                'kode' => 'U006',
                'nama' => 'Klinik Mahasiswa',
                'jenis' => 'Kesehatan',
                'status' => 'Open',
                'kapasitas' => 86,
                'lokasi' => 'Gedung Kesehatan, Lantai 1',
                'petugas' => 'dr. Anita Wijaya',
                'kontak' => '081234567895'
            ],
            [
                'kode' => 'U007',
                'nama' => 'Himpunan Mahasiswa Teknik',
                'jenis' => 'Kemahasiswaan',
                'status' => 'Open',
                'kapasitas' => 83,
                'lokasi' => 'Gedung Teknik, Lantai 1',
                'petugas' => 'Rizky Pratama',
                'kontak' => '081234567896'
            ],
            [
                'kode' => 'U008',
                'nama' => 'Fakultas Pertanian',
                'jenis' => 'Akademik',
                'status' => 'Open',
                'kapasitas' => 78,
                'lokasi' => 'Gedung Pertanian, Lantai 1-3',
                'petugas' => 'Dr. I Made Sudarma',
                'kontak' => '081234567897'
            ],
            [
                'kode' => 'U009',
                'nama' => 'Fakultas Ekonomi',
                'jenis' => 'Akademik',
                'status' => 'Open',
                'kapasitas' => 296,
                'lokasi' => 'Gedung Ekonomi, Lantai 1-4',
                'petugas' => 'Prof. Linda Susanti',
                'kontak' => '081234567898'
            ],
            [
                'kode' => 'U010',
                'nama' => 'Kolam Renang Kampus',
                'jenis' => 'Olahraga',
                'status' => 'Maintenance',
                'kapasitas' => 364,
                'lokasi' => 'Area Olahraga Kampus',
                'petugas' => 'Denny Setiawan',
                'kontak' => '081234567899'
            ],
            [
                'kode' => 'U011',
                'nama' => 'Lab Komputer Pusat',
                'jenis' => 'Laboratorium',
                'status' => 'Open',
                'kapasitas' => 50,
                'lokasi' => 'Gedung Rektorat, Lantai 2',
                'petugas' => 'Anton Wibowo',
                'kontak' => '081234567900'
            ],
            [
                'kode' => 'U012',
                'nama' => 'Perpustakaan Pusat',
                'jenis' => 'Perpustakaan',
                'status' => 'Open',
                'kapasitas' => 200,
                'lokasi' => 'Gedung Perpustakaan, Lantai 1-3',
                'petugas' => 'Dra. Siti Aminah',
                'kontak' => '081234567901'
            ],
            [
                'kode' => 'U013',
                'nama' => 'Lab Kimia',
                'jenis' => 'Laboratorium',
                'status' => 'Maintenance',
                'kapasitas' => 35,
                'lokasi' => 'Gedung MIPA, Lantai 2',
                'petugas' => 'Dr. Ratna Dewi',
                'kontak' => '081234567902'
            ],
            [
                'kode' => 'U014',
                'nama' => 'Perpustakaan Fakultas Hukum',
                'jenis' => 'Perpustakaan',
                'status' => 'Open',
                'kapasitas' => 80,
                'lokasi' => 'Gedung Hukum, Lantai 1',
                'petugas' => 'Rina Wulandari',
                'kontak' => '081234567903'
            ],
            [
                'kode' => 'U015',
                'nama' => 'Lab Fisika',
                'jenis' => 'Laboratorium',
                'status' => 'Closed',
                'kapasitas' => 40,
                'lokasi' => 'Gedung MIPA, Lantai 1',
                'petugas' => 'Drs. Bambang Supriyadi',
                'kontak' => '081234567904'
            ],
        ];

        foreach ($units as $data) {
            // Verify that the jenis exists in type_units
            if ($types->has($data['jenis'])) {
                Unit::firstOrCreate(
                    ['kode' => $data['kode']],
                    $data
                );
            }
        }
    }
}
