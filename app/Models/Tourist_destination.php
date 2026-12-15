<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tourist_destination extends Model
{
    use HasFactory;
    protected $table="tourist_destination";
    public $timestamps = false;
    protected $primaryKey = 'touristID';


    protected $fillable=["touristID","categoryID","touristName","image_url","tourist_destination"];
}