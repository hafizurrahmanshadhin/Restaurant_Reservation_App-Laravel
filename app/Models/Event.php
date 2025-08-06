<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Event extends Model {
    use HasFactory;

    protected $guarded = [];

    // Default image URL
    private $defaultImage = 'default_images/no_image_found.png';

    protected $casts = [
        'user_id'                          => 'integer',
        'category_id'                      => 'integer',
        'tiktok_follower_limitation'       => 'integer',
        'submit_short_video_tiktok'        => 'integer',
        'instragram_follower_limitation'   => 'integer',
        'submit_short_video_instragram'    => 'integer',
        'submit_short_video_youtube'       => 'integer',
        'subscriber_limitation'            => 'integer',
        'gender_qualification'             => 'integer',
        'followers_qualification'          => 'integer',
        'subscribe_qualification'          => 'integer',
        'province_id'                      => 'integer',
        'age_qualification'                => 'integer',
        'tiktok_follower_limitation'       => 'integer',
        'tiktok_follower_qualification'    => 'integer',
        'instagram_follower_qualification' => 'integer',
        'allowed_person'                   => 'integer',
        'age_limitation'                   => 'integer',
    ];

    public function eventBookings() {
        return $this->hasMany(EventBooking::class);
    }

    // Event Booking Info
    public function booking() {
        return $this->hasOne(EventBooking::class, 'event_id')->where('user_id', Auth::user()->id);
    }

    public function countEventBookings() {
        return $this->eventBookings()->count();
    }

    /**
     * Get Province Data
     * One To OneRelationship
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function province() {
        return $this->hasOne(Province::class, 'id', 'province_id');
    }

    /**
     * Get Category Data
     * One To OneRelationship
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function category() {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }

    /**
     * Get Category Data
     * One To OneRelationship
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function user() {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function getImage() {
        return $this->image_url ?: $this->defaultImage;
    }
}
