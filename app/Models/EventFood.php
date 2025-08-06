<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventFood extends Model {
    use HasFactory;
    public function images() {
        // return $this->hasMany(EventFoodImage::class, 'event_food_id');

        // Default image URL
        $defaultImage = 'default_images/no_image_found.png';

        // Check if the event has any images, return the first one or the default
        return $this->hasMany(EventFoodImage::class, 'event_food_id')->first() ?: $defaultImage;
    }
}
