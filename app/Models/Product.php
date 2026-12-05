<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Awais69735\Recommendation\Traits\CanBeRecommended;

class Product extends Model
{
    use SoftDeletes;
    
    use CanBeRecommended;
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'size',
        'image_path',
        'quantity',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function orderItem()
    {
        return $this->hasMany(OrderItem::class);
    }
}
