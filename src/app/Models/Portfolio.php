<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'name',
        'title',
        'bio',
        'photo',

        'github',
        'linkedin',
        'instagram',

        'email',
        'location',
        'education',
        'freelance',
    ];
}