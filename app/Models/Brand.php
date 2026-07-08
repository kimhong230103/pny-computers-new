<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'order',
        'status',
        'created_by',
        'slug',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function categoryBrands()
    {
        return $this->hasMany(CategoryBrand::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_brands', 'brand_id', 'category_id');
    }
}
