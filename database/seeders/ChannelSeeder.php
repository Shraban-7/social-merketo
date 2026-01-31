<?php

namespace Database\Seeders;

use App\Models\PublisherChannel;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChannelSeeder extends Seeder
{
    public function run(): void
    {
        $publishers = User::publisher()->get();
        
        foreach($publishers as $publisher) {

            PublisherChannel::create([
                'user_id' => $publisher->id,
                'name' => $publisher->name,
                'slug' => str_slug($publisher->name),
                'link' => 'https://www.youtube.com/channel/'.str_slug($publisher->name),
                'platform' => YOUTUBE
            ]);

            PublisherChannel::create([
                'user_id' => $publisher->id,
                'manager_account_id' => 1,
                'name' => $publisher->name,
                'slug' => str_slug($publisher->name),
                'link' => 'https://www.facebook.com/pages/'.str_slug($publisher->name),
                'platform' => FACEBOOK
            ]);
        }
    }
}