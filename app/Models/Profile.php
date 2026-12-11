<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name',
        'professional_title',
        'introduction',
        'profile_image',
        'about_me',
        'hobbies',
        'goals',
        'personal_background',
        'address',
        'phone',
        'email',
        'facebook',
    ];
}
