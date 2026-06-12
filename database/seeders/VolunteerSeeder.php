<?php

namespace Database\Seeders;

use App\Models\Volunteer;
use Illuminate\Database\Seeder;

class VolunteerSeeder extends Seeder
{
    public function run(): void
    {
        $volunteers = [
            [
                'name' => 'Rizky Pratama',
                'phone' => '0812-8811-0001',
                'coverage_area' => 'RT 01-02 / Gang Melati',
                'on_duty' => true,
                'notes' => 'Koordinator selang air & APAR',
            ],
            [
                'name' => 'Siti Lestari',
                'phone' => '0813-8811-0002',
                'coverage_area' => 'RT 03 / Blok C',
                'on_duty' => true,
                'notes' => 'Evakuasi lansia & anak-anak',
            ],
            [
                'name' => 'Andi Saputra',
                'phone' => '0857-8811-0003',
                'coverage_area' => 'RT 04-05 / Area Mushola',
                'on_duty' => false,
                'notes' => 'Cadangan malam hari',
            ],
        ];

        foreach ($volunteers as $volunteer) {
            Volunteer::query()->updateOrCreate(
                ['name' => $volunteer['name']],
                $volunteer
            );
        }
    }
}
