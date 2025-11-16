<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HomeWelcome;

class HomeWelcomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $object = new HomeWelcome();
        $object->heading = "Welcome to Our Website";
        $object->description = "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's stan when an unknown printer took a galley of type and scramble. Lorem Ipsum is simply dummy text of the printing and typesetting industry.";
        $object->photo = "home_welcome.jpg";
        $object->button_text = "Read More";
        $object->button_link = "#";
        $object->status = "show";
        $object->save();
    }
}
