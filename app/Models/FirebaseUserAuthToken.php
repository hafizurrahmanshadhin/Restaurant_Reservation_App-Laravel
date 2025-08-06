<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirebaseUserAuthToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'uid', 'email', 'firebase_token'
    ];
}
