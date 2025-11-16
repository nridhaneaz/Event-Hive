<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HomeBanner;

class HomeBannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $obj = new HomeBanner;
        $obj->heading = "Welcome to Event Hive";
        $obj->subheading = "September 29-4, 2025, Dhaka, Bangladesh";
        $obj->text = "Join us at our next networking event and conference! Connect with industry professionals, engage in insightful discussions, and attend hands-on workshops. Learn from experts, collaborate on innovative ideas, and build lasting relationships.";
        $obj->background = "home_banner_123456.jpg";
        $obj->event_date = "09/29/2025"; //month/date/year
        $obj->event_time = "15:00:00"; //HH:MM:SS
        $obj->save();
        
    }
}
