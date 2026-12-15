<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class feedback extends Model
{
    use HasFactory;

    protected $table="feedback";

    public $timestamps = false;

    protected $fillable= ['id','tourID',"userID","date","content","categoryID",'rate'];
}