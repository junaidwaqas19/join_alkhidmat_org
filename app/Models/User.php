<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'volunteer_name',
        'username_id',
        'father_name',
        'dob',
        'volunteer_type',
        'blood_group',
        'gender',
        'email',
        'cnic_no',
        'mobile_no',
        'emergency_contact_no',
        'country_name',
        'city_name',
        'profile_photo_path',
        'approved_date',
        'blocked_date',
        'office_location',
        'facebook_link',
        'twiiter_link',
        'instagram_link',
        'linkedln_link',
        'working_shift',
        'working_days',
        'description' ,
        'admin_user_id',
        'skill_id',
        'IP_Address',
        'status',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_path',
    ];

    public function volunteerExperiance(){
        return $this->hasOne(VolunteerExperiance::class);
    }
    public function volunteerEducation(){
        return $this->hasone(VolunteerEducation::class);
    }
    public function skills()
    {
        return $this->belongsToMany(Skill::class);
    }
    public function hasUser($skill_id){

        return in_array($skill_id,$this->skills->pluck('id')->toArray());
    }




}
