<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class volunteerExperiance extends Model
{
    use HasFactory;

           protected $fillable =['user_id',
            'job_field',
            'organization_name',
            'designation',
            'experiance'];
                /**
     * Get the user that owns the VolunteerEducation
     *
     * @return \Illuminate\Database\Eloquent\Relations\
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
