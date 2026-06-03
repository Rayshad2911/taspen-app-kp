<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel sebelum diisi agar tidak double
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('sectors')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $sectors = [
            ['nama_sector' => 'ADM Finance Sector', 'keterangan' => 'Administrasi dan Keuangan'],
            ['nama_sector' => 'HC & GA Sector', 'keterangan' => 'Human Capital & General Affairs'],
            ['nama_sector' => 'Membership Sector', 'keterangan' => 'Pengelolaan Keanggotaan'],
            ['nama_sector' => 'Services Sector', 'keterangan' => 'Pelayanan Peserta'],
            ['nama_sector' => 'Cash & Pension Report Verif Sector', 'keterangan' => 'Verifikasi Laporan Pensiun'],
        ];

        DB::table('sectors')->insert($sectors);
    }
}