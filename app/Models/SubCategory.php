<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $fillable = [
        'image',
        'alt',
        'sub_cate_name',
        'status',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
     {
       return $this->hasMany(Product::class, 'sub_cate_id', 'id');

     }
}
