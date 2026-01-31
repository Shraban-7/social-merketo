<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\ContentCategory;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $advertiser = User::advertiser()->first();
        $publisher = User::publisher()->first();

        for($i=0; $i<10; $i++) {

            $category_ids = ContentCategory::inRandomOrder()->limit(5)->pluck('id')->toArray();
            
            $package = Package::inRandomOrder()->first();
            
            $campaign = Campaign::create([
                'user_id' => $advertiser->id,
                'package_id' => $package->id,
                'package_name' => $package->name,
                'price' => $package->price,
                'expires_at' => now()->addDays($package->duration),

                'tracking_id' => Campaign::generateTrackingId(),

                'name' => fake()->text(20),
                'start_date' => now()->format('Y-m-d'),
            ]);

            $campaign->categories()->attach($category_ids);
            $campaign->publishers()->attach([$publisher->id]);
            $campaign->attachRegions();
            $campaign->attachAgeGroups();
        }
    }
}
