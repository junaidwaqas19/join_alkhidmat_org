<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CampgainImage extends Model
{
    use HasFactory;
    protected $fillable=['admin_user_id',
                        'campgain_title',
                        'campagin_Image_frame',
                        'downloads',
                        'total_vistors',
                        'status'];

 public function ImageCampgainLists(){
      return $this->belongsTo(User::class, 'foreign_key', 'other_key');
 }

}

