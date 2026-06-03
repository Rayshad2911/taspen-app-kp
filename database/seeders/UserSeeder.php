<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan foreign key check agar bisa truncate
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('users')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // Admin
        DB::table('users')->insert([
            'nama' => 'Admin Taspen',
            'email' => 'admin@taspen.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'sector_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Branch Manager
        DB::table('users')->insert([
            'nama' => 'Branch Manager',
            'email' => 'manager@taspen.com',
            'password' => Hash::make('manager123'),
            'role' => 'branch_manager',
            'sector_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Sector Heads
        $sectorHeads = [
            ['nama' => 'Kepala ADM Finance', 'email' => 'admfinance@taspen.com', 'sector_id' => 1],
            ['nama' => 'Kepala HC & GA', 'email' => 'hcga@taspen.com', 'sector_id' => 2],
            ['nama' => 'Kepala Membership', 'email' => 'membership@taspen.com', 'sector_id' => 3],
            ['nama' => 'Kepala Services', 'email' => 'services@taspen.com', 'sector_id' => 4],
            ['nama' => 'Kepala Cash & Pension', 'email' => 'cashpension@taspen.com', 'sector_id' => 5],
        ];

        foreach ($sectorHeads as $head) {
            DB::table('users')->insert([
                'nama' => $head['nama'],
                'email' => $head['email'],
                'password' => Hash::make('sector123'),
                'role' => 'sector_head',
                'sector_id' => $head['sector_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}