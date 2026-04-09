<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Phải có dòng này để cho phép lưu dữ liệu vào các cột tương ứng
    protected $fillable = ['name', 'price', 'quantity', 'image', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}