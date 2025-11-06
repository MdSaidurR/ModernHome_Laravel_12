<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function user()
        {
        return $this->belongsTo(User::class, 'user_id');
        }
    public function mainCategory()
        {
        return $this->belongsTo(MainCategory::class, 'main_cate_id');
        }

    public function subCategory()
        {
        return $this->belongsTo(SubCategory::class, 'sub_cate_id', 'id');
        }

    public function reviews()
        {
            return $this->hasMany(Review::class, 'product_id');
        }
}
