<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RumahSakit;

class RumahSakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        RumahSakit::insert([
            [
                'nama' => 'RS Bina Waluya',
                'alamat' => 'Jakarta',
                'email' => 'rs@binawaluya.com',
                'telepon' => '0214574572'
            ],
            [
                'nama' => 'RS Santo Yusup',
                'alamat' => 'Bandung',
                'email' => 'santoyusup@rs.com',
                'telepon' => '022124875'
            ]
        ]);
    }
}
