<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ExpeditionAccountSeeder extends Seeder
{
    public function run(): void
    {
        $expeditions = [
            [
                'name' => 'JNE Express Officer',
                'email' => 'jne@ruanglemari.com',
                'courier_code' => 'jne',
                'store_name' => 'JNE Express Logistics',
            ],
            [
                'name' => 'J&T Express Officer',
                'email' => 'jnt@ruanglemari.com',
                'courier_code' => 'jnt',
                'store_name' => 'J&T Express Logistics',
            ],
            [
                'name' => 'SiCepat Ekspres Officer',
                'email' => 'sicepat@ruanglemari.com',
                'courier_code' => 'sicepat',
                'store_name' => 'SiCepat Ekspres Hub',
            ],
            [
                'name' => 'Ruang Lemari Express Kurir',
                'email' => 'kurir@ruanglemari.com',
                'courier_code' => 'ruanglemari_express',
                'store_name' => 'Ruang Lemari Instant & Sameday',
            ],
        ];

        foreach ($expeditions as $exp) {
            User::updateOrCreate(
                ['email' => $exp['email']],
                [
                    'name' => $exp['name'],
                    'password' => Hash::make('password123'),
                    'player_tag' => $exp['courier_code'],
                    'is_admin' => false,
                    'is_expedition' => true,
                    'courier_code' => $exp['courier_code'],
                    'store_name' => $exp['store_name'],
                ]
            );
        }
    }
}
