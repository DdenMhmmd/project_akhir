<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'kode' => 'TYP001',
                'nama' => 'Akademik',
                'deskripsi' => 'Academic units including faculties and departments',
                'icon' => 'school',
                'warna' => '#38bdf8',
                'is_active' => true
            ],
            [
                'kode' => 'TYP002',
                'nama' => 'Kemahasiswaan',
                'deskripsi' => 'Student affairs and organizations',
                'icon' => 'groups',
                'warna' => '#a78bfa',
                'is_active' => true
            ],
            [
                'kode' => 'TYP003',
                'nama' => 'Olahraga',
                'deskripsi' => 'Sports facilities and athletic units',
                'icon' => 'sports_soccer',
                'warna' => '#f59e0b',
                'is_active' => true
            ],
            [
                'kode' => 'TYP004',
                'nama' => 'Kesehatan',
                'deskripsi' => 'Health services and medical facilities',
                'icon' => 'local_hospital',
                'warna' => '#10b981',
                'is_active' => true
            ],
            [
                'kode' => 'TYP005',
                'nama' => 'Laboratorium',
                'deskripsi' => 'Laboratory facilities for research and education',
                'icon' => 'science',
                'warna' => '#ef4444',
                'is_active' => true
            ],
            [
                'kode' => 'TYP006',
                'nama' => 'Perpustakaan',
                'deskripsi' => 'Library and study facilities',
                'icon' => 'local_library',
                'warna' => '#ec4899',
                'is_active' => true
            ],
        ];

        foreach ($types as $type) {
            Type::firstOrCreate(
                ['kode' => $type['kode']],
                $type
            );
        }
    }
}
