<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImageCampgainList extends Model
{
    use HasFactory;

    protected $fillable=['image_path','campgain_image_id','mi_path'];

    public function campGainImages(){
         return $this->belongsToMany(CampgainImage::class);
    }


}


