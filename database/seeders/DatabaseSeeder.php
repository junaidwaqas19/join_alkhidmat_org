<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Model\User;
use App\Models\Skill;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
         \App\Models\Admin::factory()->create();
         $this->call(SkillSeeder::class);
         //$this->Call(CitySeeder::class);
         \App\Models\User::factory(8)->create()->each
         (function ($user){
                //$skills=Skill::all()->random(mt_rand(1,5))->pluck('id')->toArray();
                $skills=Skill::all()->random()->pluck('id')->toArray();
                $user->skills()->attach($user);
         });
         \App\Models\VolunteerEducation::factory(8)->create();
         \App\Models\VolunteerExperiance::factory(8)->create();


    }
}
