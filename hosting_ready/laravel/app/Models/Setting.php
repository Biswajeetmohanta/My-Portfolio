<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'address', 'about', 
        'about_image', 'resume_path', 'facebook', 'twitter', 
        'linkedin', 'github', 'instagram', 'title', 'typing_text'
    ];
}
