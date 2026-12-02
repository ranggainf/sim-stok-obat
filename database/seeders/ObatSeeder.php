<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $obats = [
            ['kode_obat' => 'OBT-001', 'nama_obat' => 'Paracetamol 500 mg', 'kategori' => 'Analgesik', 'satuan' => 'Strip', 'stok' => 120, 'stok_minimum' => 30, 'tanggal_kedaluwarsa' => '2027-08-31'],
            ['kode_obat' => 'OBT-002', 'nama_obat' => 'Amoxicillin 500 mg', 'kategori' => 'Antibiotik', 'satuan' => 'Strip', 'stok' => 65, 'stok_minimum' => 20, 'tanggal_kedaluwarsa' => '2027-05-31'],
            ['kode_obat' => 'OBT-003', 'nama_obat' => 'Vitamin C 50 mg', 'kategori' => 'Vitamin', 'satuan' => 'Strip', 'stok' => 80, 'stok_minimum' => 25, 'tanggal_kedaluwarsa' => '2028-02-29'],
            ['kode_obat' => 'OBT-004', 'nama_obat' => 'OBH Combi Batuk Flu', 'kategori' => 'Sirup', 'satuan' => 'Botol', 'stok' => 40, 'stok_minimum' => 10, 'tanggal_kedaluwarsa' => '2027-11-30'],
            ['kode_obat' => 'OBT-005', 'nama_obat' => 'Ibuprofen 400 mg', 'kategori' => 'Analgesik', 'satuan' => 'Strip', 'stok' => 55, 'stok_minimum' => 15, 'tanggal_kedaluwarsa' => '2027-09-30'],
            ['kode_obat' => 'OBT-006', 'nama_obat' => 'Antangin JRG Cair', 'kategori' => 'Herbal', 'satuan' => 'Box', 'stok' => 35, 'stok_minimum' => 10, 'tanggal_kedaluwarsa' => '2028-01-31'],
            ['kode_obat' => 'OBT-007', 'nama_obat' => 'Oralit Sachet', 'kategori' => 'Suplementasi', 'satuan' => 'Box', 'stok' => 150, 'stok_minimum' => 40, 'tanggal_kedaluwarsa' => '2028-06-30'],
            ['kode_obat' => 'OBT-008', 'nama_obat' => 'Alkohol Swab', 'kategori' => 'Alat Kesehatan', 'satuan' => 'Box', 'stok' => 25, 'stok_minimum' => 10, 'tanggal_kedaluwarsa' => '2029-03-31'],
            ['kode_obat' => 'OBT-009', 'nama_obat' => 'Cetirizine 10 mg', 'kategori' => 'Antihistamin', 'satuan' => 'Strip', 'stok' => 70, 'stok_minimum' => 20, 'tanggal_kedaluwarsa' => '2027-12-31'],
            ['kode_obat' => 'OBT-010', 'nama_obat' => 'Betadine 60 ml', 'kategori' => 'Antiseptik', 'satuan' => 'Botol', 'stok' => 30, 'stok_minimum' => 8, 'tanggal_kedaluwarsa' => '2028-10-31'],
        ];

        foreach ($obats as $obat) {
            Obat::updateOrCreate(
                ['kode_obat' => $obat['kode_obat']],
                $obat
            );
        }
    }
}
