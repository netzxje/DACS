<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    protected $table="tour";
    protected $primaryKey = 'tourID';
    protected $fillable = [
        'tourID','name', 'image_url', 'categoryID','rate', 'review_count',
        'booked_count', 'price', 'type1', 'type2', 'description'
    ];
    public function category()
{
    return $this->belongsTo(Category::class, 'category_id');
}
public $timestamps = false;
}