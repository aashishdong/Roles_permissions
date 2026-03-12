<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'fullname',
        'address',
        'number',
        'email',
        'description',
        'documents',
        'status',
    ];
        protected $casts = [
        'documents' => 'array',
    ];
}
