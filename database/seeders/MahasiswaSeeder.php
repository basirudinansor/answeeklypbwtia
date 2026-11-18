<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('mahasiswas')->insert([
            'nama' => 'Mas Janggar',
            'nim' => '24345678',
            'prodi' => 'Teknologi Informasi',
            'email' => 'janggar@mail.com',
            'nohp' => '0844373227363',
            'foto' => 'foto/ans.jpg',
        ]);        
    }
}
