<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'image',
        'caption',
        'alt',
        'subtitle',
        'slug',
        'category',
        'author',
        'status',
        'description',
        'user_id'
    ];

    protected $table = 'blogs';
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
