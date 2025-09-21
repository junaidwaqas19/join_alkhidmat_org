<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerEducation extends Model
{
    use HasFactory;
   protected $fillable =['user_id',
            'degree_name',
            'smester_status',
            'institute_name'];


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
