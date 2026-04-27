<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@atupatup.test'],
            [
                'name' => 'Atup-atup Admin',
                'password' => Hash::make('password'),
                'phone' => '09171234567',
                'address' => 'Aborlan, Palawan',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@atupatup.test'],
            [
                'name' => 'Juan Dela Cruz',
                'password' => Hash::make('password'),
                'phone' => '09181234567',
                'address' => 'Puerto Princesa, Palawan',
                'role' => 'user',
            ]
        );

        Setting::set('default_daily_limit', 30);
        Setting::set('max_visitors_per_booking', 10);

        $places = [
            [
                'title' => 'Atup-atup Falls',
                'description' => 'The main attraction — a multi-tiered waterfall tucked into the lush rainforest of Barangay Culandanum. Cool off in its natural plunge pools after the hike.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Sitio Manaile Trailhead',
                'description' => 'The official entry point in Barangay Dumanguena, Narra. Register here, meet your guide, and begin the scenic trek through farmlands and forest.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Forest Canopy Trail',
                'description' => 'A shaded path bursting with native flora, birdsong, and occasional wildlife sightings. A gentle warm-up before the steeper climb.',
                'sort_order' => 3,
            ],
            [
                'title' => 'River Crossing',
                'description' => 'A refreshing freshwater stream that you cross along the way. Perfect for a quick dip and photo stop.',
                'sort_order' => 4,
            ],
            [
                'title' => 'Mountain Viewpoint',
                'description' => 'A ridge-top clearing offering panoramic views of the Palawan backcountry — a rewarding pause mid-hike.',
                'sort_order' => 5,
            ],
            [
                'title' => 'Native Village Pitstop',
                'description' => 'A warm welcome from the local community. Learn about indigenous customs, grab local snacks, and recharge.',
                'sort_order' => 6,
            ],
        ];

        foreach ($places as $p) {
            Place::updateOrCreate(
                ['title' => $p['title']],
                array_merge($p, ['is_active' => true])
            );
        }
    }
}
