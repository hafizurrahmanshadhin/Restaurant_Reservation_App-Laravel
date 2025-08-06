<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAdditionalInformation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];
    protected $casts = [ 
        'user_id' => 'integer',  
        'instagram_followers'=> 'integer',
        'tiktok_followers'=> 'integer',
        'youtube_subscribers'=> 'integer',
    ];

    public function user()
    {
        $this->belongsTo(User::class);
    }
}
