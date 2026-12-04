<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pet;

class petSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pet = new Pet();
        $pet->name = 'Fido';
        $pet->kind = 'Dog';
        $pet->weight = 3;
        $pet->age = 2;
        $pet->breed = 'Labrador';
        $pet->location = 'Manizales';
        $pet->description = 'Friendly and playful';
        $pet->save();

        $pet = new Pet();
        $pet->name = 'Emperador';
        $pet->kind = 'cat';
        $pet->weight = 3;
        $pet->age = 0.2;
        $pet->breed = 'Alemán';
        $pet->location = 'villamaría';
        $pet->description = 'Tiny and cute';
        $pet->save();

        $pet = new Pet();
        $pet->name = 'Luna';
        $pet->kind = 'pig';
        $pet->weight = 5;
        $pet->age = 1;
        $pet->breed = 'Chanchito';
        $pet->location = 'Chinchiná';
        $pet->description = 'Loves to play in the mud';
        $pet->save();

        $pet = new Pet();
        $pet->name = 'Max';
        $pet->kind = 'Dog';
        $pet->weight = 4;
        $pet->age = 3;
        $pet->breed = 'Beagle';
        $pet->location = 'Manizales';
        $pet->description = 'Loyal and energetic';
        $pet->save();
    }
}
