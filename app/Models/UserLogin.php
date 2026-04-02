<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLogin extends Model
{
    use HasFactory;

    protected $primaryKey = 'userid';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'userid',
        'passw',
        'nama',
    ];

    protected $hidden = [
        'passw',
    ];
}
