<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $obj = new Admin;
    $obj->name = "mridha";
    $obj->email = "mrid7840@gmail.com";
    $obj->photo = "user.jpg";
    $obj->password = Hash::make('mrid7840');
    $obj->token = "";
    $obj->save();

    }
}
