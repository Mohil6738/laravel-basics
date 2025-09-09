<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Fascades\DB;
use Illuminate\Support\str;

class TestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FacadesDB::table('test')->insert([
            'name'=>str::random(10),
            'email'=>'gargmohil19@gmail.com',
        ]);

    }
}
