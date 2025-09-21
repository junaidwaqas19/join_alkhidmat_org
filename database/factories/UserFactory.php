<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\City;
class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;
    //protected $states = ["Alaska", "Alabama", "Arkansas", "American Samoa", "Arizona", "California", "Colorado", "Connecticut", "District of Columbia", "Delaware", "Florida", "Georgia", "Guam", "Hawaii", "Iowa", "Idaho", "Illinois", "Indiana", "Kansas", "Kentucky", "Louisiana", "Massachusetts", "Maryland", "Maine", "Michigan", "Minnesota", "Missouri", "Mississippi", "Montana", "North Carolina", "North Dakota", "Nebraska", "New Hampshire", "New Jersey", "New Mexico", "Nevada", "New York", "Ohio", "Oklahoma", "Oregon", "Pennsylvania", "Puerto Rico", "Rhode Island", "South Carolina", "South Dakota", "Tennessee", "Texas", "Utah", "Virginia", "Virgin Islands", "Vermont", "Washington", "Wisconsin", "West Virginia", "Wyoming"];

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
        'volunteer_name' => $this->faker->name,
        'email' => $this->faker->unique()->safeEmail,
        'username_id' =>$this->faker->regexify('[A-Za-z0-9]{' . mt_rand(4, 20) . '}'),
        'email_verified_at' => now(),
        'father_name' => $this->faker->name,
        'dob' =>  $this->dobDate(),
        'volunteer_type' => $this->faker->randomElement(['Student', 'Fresher', 'Experiance']),
        'blood_group' => $this->faker->randomElement(['O+','O-','A+','A','B+','B','AB+','AB-']),
        'gender'=> $this->faker->randomElement(['Male','Female']),
        'cnic_no'=> $this->faker->unique()->numerify('#####-#######-#') ,
        'mobile_no'=> $this->faker->unique()->numerify('##-###-#######'),
        'emergency_contact_no' => $this->faker->unique()->numerify('##-###-#######'),
        'country_name' => $this->faker->randomElement(['Punjab','Sind','KPK','Blochistan']),
        'city_name' => $this->faker->numerify('####'),
        'profile_photo_path'=> $this->faker->imageUrl('public/volunteer_profile/',640,480, null, false),
        'facebook_link' => 'https://www.facebook.com/sharer/sharer.php?u=https://pk.linkedin.com/in/khuram-shahzad-21192219',
        'twiiter_link' => 'https://pinterest.com/pin/create/button/?url=https://pk.linkedin.com/in/khuram-shahzad-21192219&media=&description',
        'instagram_link' =>'https://twitter.com/intent/tweet?url=https://pk.linkedin.com/in/khuram-shahzad-21192219&text=',
        'linkedln_link' =>'https://twitter.com/intent/tweet?url=https://pk.linkedin.com/in/khuram-shahzad-21192219&text=',
        'working_shift' => $this->faker->randomElement(['Remote','Pyhsical']),
        'working_days'  => $this->faker->randomElement(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sundat']),
        'description'   => $this->faker->paragraph(1),
        'admin_user_id' => 1,
        'status' =>   'Pending', // $this->faker->randomElement(['Pending','Block','Approved']),
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
        'remember_token' => Str::random(10),
        ];
    }

    public function dobDate(){
        $dt = $this->faker->dateTimeBetween($startDate = '-35 years', $endDate = '18 years');
        $date = $dt->format("Y-m-d");
        return $date;
    }
}
