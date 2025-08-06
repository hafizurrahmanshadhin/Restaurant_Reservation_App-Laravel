<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'user_id' => 3,
                'category_id' => 1,
                'event_name' => 'Birthday event',
                'event_image' => 'akdjfkdfj.jpg',
                'event_description' => 'this is desc event',
                'location_city' => 'sonir akhra',
                'allowed_person' => 3,
                'age_limitation' => 35,
            ],
            [
                'user_id' => 4,
                'category_id' => 2,
                'event_name' => 'Marriage event',
                'event_image' => 'akdjfkdfj.jpg',
                'event_description' => 'this is desc event',
                'location_city' => 'the mine street',
                'allowed_person' => 3,
                'age_limitation' => 70,
            ],
            [
                'user_id' => 5,
                'category_id' => 3,
                'event_name' => 'Engagement event',
                'event_image' => 'akdjfkdfj.jpg',
                'event_description' => 'this is desc event',
                'location_city' => 'dhanmondi',
                'allowed_person' => 3,
                'age_limitation' => 60,
            ],
        ];

        foreach($events as $event)
        {
            Event::create($event);
        }

    }
}
