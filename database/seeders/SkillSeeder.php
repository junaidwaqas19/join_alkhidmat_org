<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'Content Writer',
        ]);

        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'Graphic Designer',
        ]);

        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'Video Editor',
        ]);
        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'Event Management',
        ]);
        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'Marketer',
        ]);

        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'Fundraising',
        ]);

        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'Photographer',
        ]);

        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'Social Media Office',
        ]);

        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'SEO Experts',
        ]);

        Skill::create([
            'admin_user_id' => 1,
            'skills_name' => 'Developer',
        ]);



    }
}
