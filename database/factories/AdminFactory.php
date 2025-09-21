<?php

namespace Database\Factories;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AdminFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Admin::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'email_verified_at' => now(),
            'password' => '$2y$10$BcdrGnnp/TEp5MGt6IAkK.Fcd34Qx2VZyJ62SSjBgr7uqsSxvD2fm', // password
            'remember_token' => Str::random(10),
            'gender' => 'male',
            'desgination'=> 'Web Admin',
            'office_location'    => 'Central Office',
            'facebook_link'      => 'https://www.facebook.com/admin',
            'twiiter_link'       => 'https://twitter.com/admin',
            'instagram_link'     => 'https://www.instagram.com/admin',
            'linkedln_link'      => 'https://www.linkedin.com/in/admin',
        ];
    }
}
