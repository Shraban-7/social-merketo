<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            RegionSeeder::class,
            AudienceAgeGroupSeeder::class,
            UserSeeder::class,
            SettingSeeder::class,
            ContentCategorySeeder::class,
        ]);

        if (!app()->isProduction()) {
            $this->call([
                PackageSeeder::class,
                FacebookManagerAccountSeeder::class,
                ChannelSeeder::class,
                CampaignSeeder::class,
            ]);
        }
    }
}
