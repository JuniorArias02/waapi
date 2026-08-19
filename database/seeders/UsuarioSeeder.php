<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usuarios')->insert([
            'nombre' => 'Junior Arias',
            'email' => 'junior.arias04yt@gmail.com',
            'password' => Hash::make('qweasdzxc'),
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
