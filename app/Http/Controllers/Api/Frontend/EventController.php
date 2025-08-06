<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventBooking;
use App\Models\EventRating;
use App\Models\User;
use Exception;
use http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EventController extends Controller
{

    /**
     * Display a paginated list of events.
     *
     * This function retrieves a paginated list of events from the database,
     * with each page containing a specified number of items. It also provides
     * pagination metadata in the API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 20; // You can adjust this number as needed

        // Retrieve paginated Events
        $events = Event::where('user_id', Auth::guard('api')->user()->id)->latest()->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $events->currentPage(),
            'per_page' => $perPage,
            'total' => $events->total(),
            'last_page' => $events->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated events along with pagination data in the API response
        return response()->json([
            'events' => $events,
            'pagination' => $paginationData,
        ]);
    }

    /**
     * Create a new Event.
     *
     * This function receives a request containing data for creating a new event.
     * It validates the input data, uploads any provided thumbnail image,
     * and then creates a new event instance in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Validation the input data
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer|exists:categories,id',
            'event_name' => 'required|string',
            'event_image' => 'required|image|mimes:jpeg,png,jpg|max:1024',
            'location_city' => 'required|string',
            'event_description' => 'required|string',
            'allowed_person' => 'required|integer|in:1,2,3',
            'age_limitation' => 'required|string',
            'note' => 'nullable|string',
            'note_describe' => 'nullable|string',
            'tag' => 'required|string',
            'event_link' => 'required',
            'event_date' => 'required|date',
            'event_time' => 'required|date_format:H:i',
            'last_deadline_date' => 'required|date|after_or_equal:event_date',
            'last_deadline_time' => [
                'required',
                'date_format:H:i'
                // function ($attribute, $value, $fail) use ($request) {
                //     // Combine last_deadline_date and last_deadline_time
                //     $deadlineDateTime = $request->input('last_deadline_date') . ' ' . $value;

                //     // Combine event_date and event_time
                //     $eventDateTime = $request->input('event_date') . ' ' . $request->input('event_time');

                //     // Check if last_deadline_datetime is after event_datetime
                //     if (strtotime($deadlineDateTime) <= strtotime($eventDateTime)) {
                //         $fail('The last deadline time must be after the event time when the dates are the same.');
                //     }
                // },
            ],
            'tiktok_follower_limitation' => 'required|numeric',
            'submit_short_video_tiktok' => 'boolean',
            'submit_short_video_youtube' => 'boolean',
            'instragram_follower_limitation' => 'required|numeric',
            'submit_short_video_instragram' => 'boolean',
            'subscriber_limitation' => 'required|numeric',
            'gender_qualification' => 'boolean',
            'age_qualification' => 'boolean',
            'subscribe_qualification' => 'boolean',
            'event_contact_number' => 'required',
            'task_deadline_date' => 'required|date',
            'task_deadline_time' => 'required|date_format:H:i',
            'instagram_follower_qualification' => 'required|boolean',
            'tiktok_follower_qualification' => 'required|boolean',
            'province_id' => 'required|numeric|exists:provinces,id',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => '422',
            ], 422);
        }

        // random string generator
        $randomString = Str::random(20);
        // upload Image
        if ($request->has('event_image')) {
            // Image store in local
            $eventImage = Helper::fileUpload($request->file('event_image'), 'event', $request->event_image . '_' . $randomString);
        }

        try {
            $event = new Event();
            $event->user_id = Auth::guard('api')->user()->id;
            $event->category_id = $request->category_id;
            $event->event_name = $request->event_name;
            $event->event_image = $eventImage ?? 'uploads/event/default.jpg';
            $event->location_city = $request->location_city;
            $event->event_description = $request->event_description;
            $event->event_date = $request->event_date;
            $event->event_time = $request->event_time;
            $event->allowed_person = $request->allowed_person;
            $event->age_limitation = $request->age_limitation;
            $event->note = $request->note;
            $event->note_describe = $request->note_describe;
            $event->tag = $request->tag;
            $event->event_link = $request->event_link;
            $event->last_deadline_date = $request->last_deadline_date;
            $event->last_deadline_time = $request->last_deadline_time;
            $event->tiktok_follower_limitation = $request->tiktok_follower_limitation;
            $event->submit_short_video_tiktok = $request->submit_short_video_tiktok;
            $event->submit_short_video_youtube = $request->submit_short_video_youtube;
            $event->instragram_follower_limitation = $request->instragram_follower_limitation;
            $event->submit_short_video_instragram = $request->submit_short_video_instragram;
            $event->subscriber_limitation = $request->subscriber_limitation;
            $event->gender_qualification = $request->gender_qualification;
            $event->age_qualification = $request->age_qualification;
            $event->subscribe_qualification = $request->subscribe_qualification;
            $event->event_contact_number = $request->event_contact_number;
            $event->task_deadline_date = $request->task_deadline_date;
            $event->task_deadline_time = $request->task_deadline_time;
            $event->province_id = $request->province_id;

            $event->instagram_follower_qualification = $request->instagram_follower_qualification;
            $event->tiktok_follower_qualification = $request->tiktok_follower_qualification;

            $event->save();

            if ($event) {
                return response()->json([
                    'status' => true,
                    'message' => 'Event Created Successfull',
                    'data' => $event,
                    'code' => '200',
                ], 200);

            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Something went wrong',
                    'code' => '500',
                ], 500);
            }

        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'code' => '500',
            ], 500);
        }
    }

    /**
     * Get details of a specific Event.
     *
     * This function retrieves details of a specific Event from the database
     * based on the provided Event ID.
     *
     * @param  int  $eventId The ID of the Event
     * @return \Illuminate\Http\JsonResponse
     */
    public function singleEvent($eventId)
    {
        // Get the Event data
        $eventDetail = Event::where('user_id', Auth::guard('api')->user()->id)
            ->where('id', $eventId)->first();

        if ($eventDetail) {
            return response()->json([
                'status' => true,
                'data' => $eventDetail,
                'message' => 'Event detail Fetched Sucessfully!',
                'code' => '200',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Event Not Found!',
                'code' => '404',
            ], 404);
        }
    }

    /**
     * Update an existing Event.
     *
     * This function updates an existing Event in the database based on the provided data.
     * It validates the input data, uploads thumbnail image, and then
     * updates the corresponding event record in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request)
    {
        // Validation the input data
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer|exists:categories,id',
            'event_name' => 'required|string',
            'event_image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'location_city' => 'required|string',
            'event_description' => 'required|string',
            'event_date' => 'required|date',
            'event_time' => 'required|date_format:H:i',
            'allowed_person' => 'required|integer|in:1,2,3',
            'age_limitation' => 'required|string',
            'note' => 'nullable|string',
            'note_describe' => 'nullable|string',
            'tag' => 'required|string',
            'event_link' => 'required',
            'last_deadline_date' => 'required|date|after_or_equal:event_date',
            'last_deadline_time' => [
                'required',
                'date_format:H:i'
                // function ($attribute, $value, $fail) use ($request) {
                //     // Combine last_deadline_date and last_deadline_time
                //     $deadlineDateTime = $request->input('last_deadline_date') . ' ' . $value;

                //     // Combine event_date and event_time
                //     $eventDateTime = $request->input('event_date') . ' ' . $request->input('event_time');

                //     // Check if last_deadline_datetime is after event_datetime
                //     if (strtotime($deadlineDateTime) <= strtotime($eventDateTime)) {
                //         $fail('The last deadline time must be after the event time when the dates are the same.');
                //     }
                // },
            ],
            'tiktok_follower_limitation' => 'required|numeric',
            'submit_short_video_tiktok' => 'boolean',
            'submit_short_video_youtube' => 'boolean',
            'instragram_follower_limitation' => 'required|numeric',
            'submit_short_video_instragram' => 'boolean',
            'subscriber_limitation' => 'required|numeric',
            'gender_qualification' => 'boolean',
            'age_qualification' => 'boolean',
            'subscribe_qualification' => 'boolean',
            'event_contact_number' => 'required',
            'task_deadline_date' => 'required',
            'task_deadline_time' => 'required|date_format:H:i',
            'province_id' => 'required|numeric|exists:provinces,id',

            'instagram_follower_qualification' => 'required|boolean',
            'tiktok_follower_qualification' => 'required|boolean',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => '422',
            ], 422);
        }

        // Store data in database
        try {
            // Find The Event
            $event = Event::where('user_id', Auth::guard('api')->user()->id)
                ->where('id', $request->event_id)->first();

            if ($event) {
                // Update Event data
                // random string generator
                $randomString = Str::random(20);

                // upload Image
                if ($request->has('event_image')) {
                    // Remove Old thumbnail image
                    if (File::exists($event->event_image) && $event->event_image != 'uploads/event/default.jpg') {
                        File::delete($event->event_image);
                    }
                    // Image store in local
                    $eventImage = Helper::fileUpload($request->file('event_image'), 'event', $request->event_image . '_' . $randomString);
                    $event->event_image = $eventImage;
                }

                $event->event_name = $request->event_name;
                $event->category_id = $request->category_id;
                $event->event_name = $request->event_name;
                $event->location_city = $request->location_city;
                $event->event_description = $request->event_description;
                $event->event_date = $request->event_date;
                $event->event_time = $request->event_time;
                $event->allowed_person = $request->allowed_person;
                $event->age_limitation = $request->age_limitation;
                $event->note = $request->note;
                $event->note_describe = $request->note_describe;
                $event->tag = $request->tag;
                $event->event_link = $request->event_link;
                $event->last_deadline_date = $request->last_deadline_date;
                $event->last_deadline_time = $request->last_deadline_time;
                $event->tiktok_follower_limitation = $request->tiktok_follower_limitation;
                $event->submit_short_video_tiktok = $request->submit_short_video_tiktok;
                $event->submit_short_video_youtube = $request->submit_short_video_youtube;
                $event->instragram_follower_limitation = $request->instragram_follower_limitation;
                $event->submit_short_video_instragram = $request->submit_short_video_instragram;
                $event->subscriber_limitation = $request->subscriber_limitation;
                $event->gender_qualification = $request->gender_qualification;
                $event->age_qualification = $request->age_qualification;
                $event->subscribe_qualification = $request->subscribe_qualification;
                $event->event_contact_number = $request->event_contact_number;
                $event->task_deadline_date = $request->task_deadline_date;
                $event->task_deadline_time = $request->task_deadline_time;
                $event->province_id = $request->province_id;

                $event->instagram_follower_qualification = $request->instagram_follower_qualification;
                $event->tiktok_follower_qualification = $request->tiktok_follower_qualification;

                $event->save();

                if ($event) {
                    // Return success response
                    return response()->json([
                        'status' => true,
                        'message' => 'Event updated successfully',
                        'data' => $event,
                        'code' => '200',
                    ], 200);
                } else {
                    // Return error response if event not found
                    return response()->json([
                        'status' => false,
                        'message' => 'something went wrong',
                        'code' => '404',
                    ], 404);
                }

            } else {
                // Return error response if event not found
                return response()->json([
                    'status' => false,
                    'message' => 'Event not found',
                    'code' => '404',
                ], 404);
            }
        } catch (Exception $e) {
            // Return error response if an exception occurs
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'code' => '500',
            ], 500);
        }
    }

    /**
     * Delete an Event.
     *
     * This function deletes an Event from the database based on the provided event ID.
     * It also deletes any associated thumbnail image files from the storage.
     *
     * @param  int  $event_id The ID of the Event to be deleted
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($eventId)
    {
        $event = Event::where('user_id', Auth::guard('api')->user()->id)
            ->where('id', $eventId)->first();

        if ($event) {
            // Remove Old Event image
            if ($event->event_image) {
                if (File::exists($event->event_image) && $event->event_image != 'uploads/event/default.jpg') {
                    File::delete($event->event_image);
                }
            }

            $event->delete();
            return response()->json([
                'status' => true,
                'message' => 'Event successfully Deleted',
                'code' => '200',
            ], 200);
        } else {
            return response()->json([
                'status' => true,
                'message' => 'something went wrong.',
                'code' => '404',
            ], 404);
        }
    }

    /**
     * Display a paginated list of events It only Admin Can Watch.
     *
     * This function retrieves a paginated list of events from the database,
     * with each page containing a specified number of items. It also provides
     * pagination metadata in the API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function adminIndex(Request $request)
    {
        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 20; // You can adjust this number as needed

        // Retrieve paginated Events
        $events = Event::latest()->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $events->currentPage(),
            'per_page' => $perPage,
            'total' => $events->total(),
            'last_page' => $events->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated events along with pagination data in the API response
        return response()->json([
            'events' => $events,
            'pagination' => $paginationData,
        ]);
    }
    /**
     * Update an existing Event It only can change by Admin.
     *
     * This function updates an existing Event in the database based on the provided data.
     * It validates the status, event_rating, admin_report then
     * updates the corresponding event record in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateInfo(Request $request)
    {
        // Validation the input data
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|integer|exist:id, events',
            'status' => 'required|integer|in:0,1,2',
            'event_rating' => 'nullable|numeric|in:0,1,2,3,4,5',
            'admin_report' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => '422',
            ], 422);
        }

        // Store data in database
        try {
            // Find The Event
            $event = Event::where('id', $request->event_id)->first();
            // dd($event);

            if ($event) {
                $event->status = $request->status;
                $event->event_rating = $request->event_rating;
                $event->admin_report = $request->admin_report;
                $event->save();

                // Return success response
                return response()->json([
                    'status' => true,
                    'message' => 'Event Status updated successfully',
                    'data' => $event,
                    'code' => '200',
                ], 200);
            } else {
                // Return error response if Event not found
                return response()->json([
                    'status' => true,
                    'message' => 'Event not found',
                    'data' => $event,
                    'code' => '200',
                ], 200);
            }
        } catch (Exception $e) {
            // Return error response if an exception occurs
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'code' => '500',
            ], 500);
        }
    }

    /**
     * Display a paginated list of events It only Admin Can Watch.
     *
     * This function retrieves a paginated list of events from the database,
     * with each page containing a specified number of items. It also provides
     * pagination metadata in the API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function eventPending(Request $request)
    {
        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 20; // You can adjust this number as needed

        // Retrieve paginated Events
        $events = Event::latest()->where('status', "1")->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $events->currentPage(),
            'per_page' => $perPage,
            'total' => $events->total(),
            'last_page' => $events->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated events along with pagination data in the API response
        return response()->json([
            'events' => $events,
            'pagination' => $paginationData,
        ]);
    }

    /**
     * Get My Eventrs
     * @return \Illuminate\Http\Response
     */
    public function MyEvents()
    {
        $myEvents = Event::where('user_id', auth()->user()->id)->get();
        $myEvents->each(function ($event) {
            $event->participant = $event->countEventBookings();
        });
        if ($myEvents == null) {
            return response()->json([
                "status" => false,
                "data" => [],
                "message" => "No Event Found",
            ]);
        }
        return response()->json([
            "status" => true,
            "data" => $myEvents,
            "message" => "My Events Get Successfull",
        ]);
    }
    /**
     * Get Past Eventrs
     * @return \Illuminate\Http\Response
     */
    public function passedEvents()
    {
        $pastEvents = Event::where('event_date', '<', now())->orderBy('event_date')->where('user_id', auth()->user()->id)->get();
        $pastEvents->each(function ($event) {
            $event->participant = $event->countEventBookings();
        });
        if ($pastEvents == null) {
            return response()->json([
                "status" => false,
                "data" => [],
                "message" => "No Event Found",
            ]);
        }
        return response()->json([
            "status" => true,
            "data" => $pastEvents,
            "message" => "Past Events Get Successfull",
        ]);
    }

    /**
     * Get Upcomming Eventrs
     * @return \Illuminate\Http\Response
     */
    public function upcomingEvents()
    {
        $upcomingEvents = Event::where('event_date', '>', now())->orderBy('event_date')->where('user_id', auth()->user()->id)->get();
        $upcomingEvents->each(function ($event) {
            $event->participant = $event->countEventBookings();
        });
        if ($upcomingEvents == null) {
            return response()->json([
                "status" => false,
                "data" => [],
                "message" => "No Event Found",
            ]);
        }
        return response()->json([
            "status" => true,
            "data" => $upcomingEvents,
            "message" => "Upcomming Events Get Successfull",
        ]);
    }
    /**
     * Get Pending Eventrs
     * @return \Illuminate\Http\Response
     */
    public function pendingEvents()
    {
        $pendingEvent = Event::where('status', '0')->orderBy('event_date')->where('user_id', auth()->user()->id)->get();
        $pendingEvent->each(function ($event) {
            $event->participant = $event->countEventBookings();
        });
        if ($pendingEvent == null) {
            return response()->json([
                "status" => false,
                "data" => [],
                "message" => "No Event Found",
            ]);
        }
        return response()->json([
            "status" => true,
            "data" => $pendingEvent,
            "message" => "Pending Events Get Successfull",
        ]);
    }

    /**
     * Get Event Id and User Id
     * For the shared links
     * @parent Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function eventSharedLinks(Request $request)
    {
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|integer|exists:events,id',
            'user_id' => 'required|integer|exists:users,id',
        ]);
        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => 422,
            ], 422);
        }

        $booking = EventBooking::where('event_id', $request->event_id)->with('event')->where('user_id', $request->user_id)->first();
        if ($booking) {
            return response()->json([
                'status' => true,
                'message' => "Event Booking Data Get Successfull",
                'data' => $booking,
                'code' => 200,
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => "Data Not Found",
                'data' => [],
                'code' => 404,
            ], 404);
        }

    }

    /**
     * Rating specific Event
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function eventRating(Request $request)
    {
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|integer|exists:events,id',
            'rating' => 'required|numeric|in:0,1,2,3,4,5',
        ]);
        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => 422,
            ], 422);
        }
        $event = Event::find($request->event_id);
        if ($event) {

            $eventRating = EventRating::where('event_id', $request->event_id)->where('user_id', auth()->user()->id)->first();

            if ($eventRating) {
                // Rtating Update Specific Event Pivot Table
                $eventRating->rating = $request->rating;
                $eventRating->save();
            } else {
                // Rtating Create Specific Event Pivot Table
                $eventRating = new EventRating();
                $eventRating->event_id = $request->event_id;
                $eventRating->user_id = auth()->user()->id;
                $eventRating->rating = $request->rating;
                $eventRating->save();
            }
            $__eventRating = Helper::GetRating('event', $request->event_id);
            $__dec = number_format($__eventRating, 1);
            // Store Rating inside Event
            $event->event_rating = $__dec;
            $event->save();
            return response()->json([
                'status' => true,
                'message' => "Event Rating Successfull",
                'code' => 200,
            ], 200);

        } else {
            return response()->json([
                'status' => false,
                'message' => "Data Not Found",
                'data' => [],
                'code' => 404,
            ], 404);
        }
    }

}
