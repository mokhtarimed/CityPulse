<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('partners')->insert([
            [
                'name' => 'Pharmacie Al Shifa - صيدلية الشفاء',
                'type' => 'pharmacy',
                'city' => 'Al Hoceima',
                'address' => 'Avenue Tariq Ibn Ziad',
                'phone' => '0539987654',
                'latitude' => '35.2442',
                'longitude' => '-3.9312',
                'is_active' => true, // شغال دابا (في الحراسة)
                'is_24h' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Amrani Tazi - د. العمراني التازي',
                'type' => 'medecin',
                'city' => 'Chefchaouen',
                'address' => 'Rue Hassan II, Centre Ville',
                'phone' => '0539912345',
                'latitude' => '35.1688',
                'longitude' => '-5.2636',
                'is_active' => true,
                'is_24h' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ambulance Express - إسعاف السريع',
                'type' => 'ambulance',
                'city' => 'Al Hoceima',
                'address' => 'Près de l’Hôpital Régional',
                'phone' => '0661998877',
                'latitude' => '35.2415',
                'longitude' => '-3.9280',
                'is_active' => true,
                'is_24h' => true, // خدامين 24/7
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Café Puerto Rico - مقهى بورتوريكو',
                'type' => 'cafe',
                'city' => 'Al Hoceima',
                'address' => 'Boulevard Mohamed V',
                'phone' => '0539934455',
                'latitude' => '35.2470',
                'longitude' => '-3.9330',
                'is_active' => true,
                'is_24h' => true, // مفتوح 24 ساعة
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mini Market City - أسواق المدينة',
                'type' => 'market',
                'city' => 'Chefchaouen',
                'address' => 'Avenue Allal Ben Abdallah',
                'phone' => '0539921122',
                'latitude' => '35.1705',
                'longitude' => '-5.2610',
                'is_active' => true,
                'is_24h' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}