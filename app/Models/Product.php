<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'sku',
        'short_description',
        'description',
        'price',
        'discount_price',
        'status',
        'category_id',
        'collection_id',
        'tags',
        'main_image',
        'hover_image',
        'gallery_images',
    ];

    protected $casts = [
        'gallery_images' => 'array',
    ];

   public function category()
{
    return $this->belongsTo(\App\Models\Category::class);
}

    public function collection(){
    return $this->belongsTo(Collection::class);
}

    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('price');
    }
}