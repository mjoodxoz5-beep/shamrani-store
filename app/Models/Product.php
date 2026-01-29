<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'part_number',
        'name_ar',
        'name_en',
        'price',
        'image',
        'description',
        'quantity',
    ];

    // علاقة المنتج مع الخيارات
    public function options()
    {
        return $this->hasMany(ProductOption::class);
    }
}
