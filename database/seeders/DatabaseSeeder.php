<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Partner;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. إنشاء حساب الـ Admin الرئيسي باش تدخل بيه ديريكت
        User::create([
            'name' => 'Admin CityPulse',
            'email' => 'admin@citypulse.com',
            'password' => Hash::make('admin1234'), // الكود باش غاتدخل للـ Admin
            'email_verified_at' => now(),
        ]);

        // 2. إنشاء صيدليات (Pharmacies) للتجربة
        Partner::create([
            'name' => 'Pharmacie Al Hoceima',
            'email' => 'ph.alhoceima@gmail.com',
            'type' => 'pharmacy',
            'city' => 'Al Hoceima',
            'address' => 'Avenue Mohammed V, Al Hoceima',
            'phone' => '0539987654',
            'latitude' => '35.2442',
            'longitude' => '-3.9311',
            'activation_code' => 'PH1111',
            'is_active' => true, // مفعلة وموجدة باش تبان ف الـ Search
            'is_24h' => true,
        ]);

        Partner::create([
            'name' => 'Pharmacie De Garde Nador',
            'email' => 'ph.nador@gmail.com',
            'type' => 'pharmacy',
            'city' => 'Nador',
            'address' => 'Route de Principal, Nador',
            'phone' => '0539912345',
            'latitude' => '35.1681',
            'longitude' => '-2.9335',
            'activation_code' => 'PH2222',
            'is_active' => true,
            'is_24h' => true,
        ]);

        // 3. إنشاء أطباء ومقاهي إضافية لتنويع البحث
        Partner::create([
            'name' => 'Dr. El Amrani (Généraliste)',
            'email' => 'dr.amrani@gmail.com',
            'type' => 'medecin',
            'city' => 'Al Hoceima',
            'address' => 'Rue Tarik Ibn Ziad, Al Hoceima',
            'phone' => '0661234567',
            'activation_code' => 'MD3333',
            'is_active' => true,
            'is_24h' => false,
        ]);

        Partner::create([
            'name' => 'Café Panoramic 24h',
            'email' => 'cafe.panoramic@gmail.com',
            'type' => 'cafe',
            'city' => 'Nador',
            'address' => 'Corniche de Nador',
            'phone' => '0662345678',
            'activation_code' => 'CF4444',
            'is_active' => true,
            'is_24h' => true,
        ]);
    }
}