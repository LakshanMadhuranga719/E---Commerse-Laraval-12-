<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    Public Function category()
    {
        return $this->belongsTo(Category::class,'category_id');
    }

    Public Function brand()
    {
        return $this->belongsTo(Brand::class,'brand_id');
    }


}
