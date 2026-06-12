<?php

namespace Database\Seeders;

use App\Models\FireIncident;
use App\Models\IncidentTimeline;
use Illuminate\Database\Seeder;

class FireIncidentSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'reporter_name' => 'Koordinator RT 03',
                'phone' => '0812-1000-0001',
                'location' => 'Gang Melati RT 03/RW 06',
                'severity_level' => 'Tinggi',
                'source_risk' => 'Listrik',
                'near_lpg' => false,
                'priority_level' => 2,
                'description' => 'Percikan dari kabel tua dekat meteran rumah petak.',
                'status' => 'Dalam Penanganan',
                'latitude' => -6.2088301,
                'longitude' => 106.8455990,
                'occurred_at' => now()->subHours(5),
            ],
            [
                'reporter_name' => 'Warga Blok C',
                'phone' => '0813-2000-0002',
                'location' => 'Blok C dekat warung gas 3kg',
                'severity_level' => 'Kritis',
                'source_risk' => 'Gas',
                'near_lpg' => true,
                'priority_level' => 1,
                'description' => 'Kebocoran selang gas memicu api di area dapur bersama.',
                'status' => 'Dalam Penanganan',
                'latitude' => -6.2084301,
                'longitude' => 106.8462990,
                'occurred_at' => now()->subHours(2),
            ],
            [
                'reporter_name' => 'Relawan Siaga',
                'phone' => '0857-3000-0003',
                'location' => 'Belakang Mushola Al-Ikhlas',
                'severity_level' => 'Sedang',
                'source_risk' => 'Pembakaran Sampah',
                'near_lpg' => false,
                'priority_level' => 3,
                'description' => 'Api sampah membesar karena angin kencang, sudah dipadamkan.',
                'status' => 'Selesai',
                'latitude' => -6.2091100,
                'longitude' => 106.8449900,
                'occurred_at' => now()->subDay(),
            ],
        ];

        foreach ($data as $incident) {
            $created = FireIncident::query()->updateOrCreate(
                [
                    'reporter_name' => $incident['reporter_name'],
                    'location' => $incident['location'],
                ],
                $incident
            );

            $baseTime = $created->occurred_at ?? now();

            IncidentTimeline::query()
                ->where('fire_incident_id', $created->id)
                ->delete();

            IncidentTimeline::query()->insert([
                [
                    'fire_incident_id' => $created->id,
                    'status' => 'Dilaporkan',
                    'note' => 'Laporan diterima dari warga.',
                    'changed_at' => $baseTime,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'fire_incident_id' => $created->id,
                    'status' => 'Diverifikasi',
                    'note' => 'Koordinator RT memverifikasi lokasi dan tingkat risiko.',
                    'changed_at' => $baseTime->copy()->addMinutes(10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'fire_incident_id' => $created->id,
                    'status' => $created->status === 'Selesai' ? 'Selesai' : 'Ditangani',
                    'note' => $created->status === 'Selesai'
                        ? 'Penanganan selesai dan pendinginan area aman.'
                        : 'Relawan dan damkar sedang melakukan penanganan.',
                    'changed_at' => $baseTime->copy()->addMinutes(25),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
