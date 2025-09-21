<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\VolunteerEducation;
use App\Models\User;

class VolunteerEducationFactory extends Factory
{

    protected $model = VolunteerEducation::class;   
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::all()->random()->id,
            'degree_name'  =>$this->faker->randomElement(['MBA','MCS','MIT','BA','MA','MPHIL']),
            'smester_status' => $this->faker->randomElement(['smester-1','smester-2','smester-3','smester-4','smester-5','smester-6','smester-7','smester-8','Completed']),
            'institute_name' => $this->faker->randomElement(['Superior','UMT','UCP','ULO','UET','NUST','FAST']),
        ];
    }
}
