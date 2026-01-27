<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tipe;

class TipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $tipes = [
            
                ['nama_tipe' => 'Premium'],
                ['nama_tipe' => 'Reguler'],
            
            ];

        foreach($tipes as $tipe){
            Tipe::create(['nama' => $tipe['nama_tipe']]);
        }
    }
}
