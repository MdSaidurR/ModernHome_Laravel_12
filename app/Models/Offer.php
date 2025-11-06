<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
  protected $fillable = [
        'image',
        'caption',
        'title',
        'status',
        'offertime',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
