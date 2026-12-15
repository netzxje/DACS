<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    use HasFactory;
    protected $table="users";
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','username','pass','email','ho','ten','SDT','ma_quyen'
    ];
    public $timestamps = false;
}