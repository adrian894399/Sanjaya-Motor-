<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ShowroomSettingSeeder::class,
            WhatsappAdminSeeder::class,
            BannerSeeder::class,
            TestimonialSeeder::class,
            LeasingSeeder::class,
            LeasingRuleSeeder::class,
            ReferencePriceSeeder::class,
            MotorcycleSeeder::class,
            SampleActivitySeeder::class,
        ]);
    }
}
