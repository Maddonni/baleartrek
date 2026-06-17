<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Zone;

class ZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonData = file_get_contents('c:\\temp\\baleartrek\\zones.json');
        $zones = json_decode($jsonData, true);

        // Insertar cada registro en la tabla
        foreach ($zones['zones']['zona'] as $zone) {
            Zone::create([
                'name'  => $zone['Nom'],
            ]);
        }
    }
}
