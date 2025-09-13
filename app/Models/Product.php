<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Category;
use App\Models\Brand;
class Product extends Model
{
    protected $table = 'Product';
    use SoftDeletes;
    protected $fillable = [
        'name',
        'category_id',
        'brand_id',
        'price_root',
        'price_sale',
        'qty',
        'description',
        'status',
        'thumbnail'
    ];

    // Định nghĩa mối quan hệ
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }
}
