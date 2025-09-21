<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\VolunteerExperiance;
use App\Models\User;

class VolunteerExperianceFactory extends Factory
{
    protected $model = VolunteerExperiance::class;
    public function ExperianceVolunteer(){
        $users = User::where('volunteer_type','Experiance')->get();
        return $users->random()->id;
    } 
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => $this->ExperianceVolunteer() ,
            'job_field' => $this->faker->randomElement(['Doctor','Engineer','Managment','Agricultral','Teacher','Business','IT']),
            'organization_name'=> $this->faker->randomElement(['Pel','Doctor Hospital','Punjab School','Telcon']),
            'designation' => $this->faker->randomElement(['Accountant','Civil Engineer','It Administator','Computer Teacher','Buisness Development']),            
            'experiance'  => $this->faker->randomElement(['b/w 0 to 1 years','b/w 1 to 2 years','b/w 2 to 3 years','b/w 3 to 4 years',
                'b/w 4 to 5 years','b/w 5 to 6 years','More Than fiver years']),                
            

        ];
    }
}
