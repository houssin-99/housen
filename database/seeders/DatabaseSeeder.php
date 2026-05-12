<?php

namespace Database\Seeders;

use App\Models\Frituur;
use App\Models\SnackBox;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Maak een Frituur aan
        $frituur = Frituur::create([
            'name' => 'Frituur De Smulpaap',
            'location' => 'Genk', 
        ]);

        // 2. Maak een paar SnackBoxen aan voor deze frituur
        SnackBox::create([
            'frituur_id' => $frituur->id,
            'name' => 'Vrijdag Verrassing',
            'price' => 4.50,
            'is_reserved' => false,
        ]);

        SnackBox::create([
            'frituur_id' => $frituur->id,
            'name' => 'Studenten Box',
            'price' => 3.00,
            'is_reserved' => false,
        ]);
    }
}
