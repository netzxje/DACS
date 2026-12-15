<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $table="bills";
    protected $primaryKey = 'ID';

    public $timestamps = false;


    protected $fillable= ['ID','userID','tourID','SDT','email','date','price'];
}