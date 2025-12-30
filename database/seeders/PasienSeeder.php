<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pasien;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Pasien::create([
            'no_rm' => '00001',
            'nama' => 'Anwar',
            'alamat' => 'Jakarta',
            'no_telepon' => '0812345678910',
            'rumah_sakit_id' => 1
        ]);
    }
}
