<?php

namespace App\Http\Controllers\Api\Frontend;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Event;
use Illuminate\Support\Str;
use App\Models\EventBooking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
// use Endroid\QrCode\QrCode;
// use Endroid\QrCode\Writer\PngWriter;
use App\Notifications\NewNotification;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EventBookingController extends Controller
{
    /**
     * Create a new Event Booking.
     *
     * This function receives a request containing data for creating a new event booking.
     * It validates the input data,
     * and then creates a new event booking instance in the database.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|integer|exists:events,id',
            'event_booking_date_time' => 'date',
            'event_book_id_code' => 'unique:event_bookings,event_book_id_code',
            'booking_status' => 'nullable|integer|in:0,1,2',
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    'status' => false,
                    'message' => $validator->errors(),
                    'code' => '422',
                ],
                422,
            );
        }

        // Get event by event_id to generate data
        $event = Event::where('id', $request->event_id)
            ->with('booking')
            ->first();

        if ($event->booking) {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'You have already booked this event. Please check your event booking history.',
                    'code' => '409',
                ],
                409,
            );
        }

        $user = Auth::user();

        // Generate event_book_id_code and unique ID code
        do {
            $idCode = '';
            for ($i = 1; $i <= 12; $i++) {
                $idCode .= mt_rand(0, 9);
                if ($i % 3 == 0 && $i < 12) {
                    $idCode .= ' ';
                }
            }
            // Check if the generated ID code already exists in the database
        } while (EventBooking::where('event_book_id_code', $idCode)->exists());

        // Insert data
        $eventBooking = new EventBooking();
        $eventBooking->user_id = $user->id;
        $eventBooking->event_id = $request->event_id;
        $eventBooking->event_booking_date_time = Carbon::now();
        $eventBooking->event_book_id_code = $idCode;
        $eventBooking->event_qr_code = null; // Remove QR code generation
        $eventBooking->event_book_invitation_pdf = null; // Remove PDF generation
        $eventBooking->save();

        $bookingData = EventBooking::where('id', $eventBooking->id)
            ->with(['event', 'user'])
            ->first();

        // event user notification request
        $message = auth()->user()->first_name . ' has request to join event ' . $bookingData->event->event_name;
        $owner = User::findOrFail($bookingData->event->user_id);
        if (!empty($owner)) {
            $owner->notify(new NewNotification($message, $user, $bookingData->event->id));
        }

        $adminUsers = User::where('role', 'admin')->get();
        foreach ($adminUsers as $admin) {
            $admin->notify(new NewNotification($message, $user, $bookingData->event->id));
        }

        return response()->json(
            [
                'status' => true,
                'message' => 'Event Booking Created Successfully',
                'eventRequst' => 'User has requested to join your event',
                'data' => $bookingData,
                'code' => '200',
            ],
            200,
        );
    }

    /**
     * Task Link Add Any specific Event Booking.
     * @param Request $request
     * @return JsonResponse
     */
    public function taskLink(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'event_booking_id' => 'required|integer',
            'instagram_link' => 'nullable|url',
            'tiktok_link' => 'nullable|url',
            'youtube_link' => 'nullable|url',
        ]);
        // Check if validation fails
        if ($validator->fails()) {
            return response()->json(
                [
                    'status' => false,
                    'message' => $validator->errors(),
                    'code' => '422',
                ],
                422,
            );
        }

        $eventBooking = EventBooking::where('id', $request->event_booking_id)
            ->where('user_id', Auth::guard('api')->user()->id)
            ->first();
        if (!$eventBooking) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'Event Booking Not Found',
                    'data' => $eventBooking,
                    'code' => '404',
                ],
                200,
            );
        }
        $eventBooking->instagram_link = $request->instagram_link;
        $eventBooking->tiktok_link = $request->tiktok_link;
        $eventBooking->youtube_link = $request->youtube_link;
        $eventBooking->save();

        return response()->json(
            [
                'status' => true,
                'message' => 'Event Booking Updated Successfull',
                'data' => $eventBooking,
                'code' => '200',
            ],
            200,
        );
    }

    /**
     * Display a list of event Booking Upcoming Records.
     *
     * This function retrieves a list of event Booking Upcoming Records from the database,
     * with each page containing a specified number of items.
     * It also provides in the API response.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function upcomingRecords(Request $request): JsonResponse
    {
        // Get EventBooking data with associated Event where event_date is in the future
        // $eventBookings = EventBooking::with('event')
        //     ->where('user_id', Auth::guard('api')->user()->id)
        //     ->whereHas('event', function ($query) {
        //         $query->where('event_date', '>=', Carbon::today()->toDateString());
        //     })
        //     ->get();
        $eventBookings = EventBooking::with(['event', 'user.UserDetail'])
        ->where('user_id', Auth::guard('api')->user()->id)
        ->whereHas('event', function ($query) {
            $query->where('event_date', '>=', Carbon::today()->toDateString());
        })
        ->get();

        // Count for Existence
        $count = $eventBookings->count();

        if ($count > 0) {
            return response()->json(
                [
                    'status' => true,
                    'data' => $eventBookings,
                    'message' => 'Upcoming Event Fetched Successfully!',
                    'code' => '200',
                ],
                200,
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Event Not Found!',
                    'code' => '404',
                ],
                404,
            );
        }
    }

    public function pastRecords(): JsonResponse
    {
        // Get EventBooking data with associated Event where event_date is in the future
        $eventBookings = EventBooking::with('event')
            ->where('user_id', Auth::guard('api')->user()->id)
            ->whereHas('event', function ($query) {
                $query->where('event_date', '<', Carbon::today()->toDateString());
            })
            ->get();

        // Count for Existence
        $count = $eventBookings->count();

        if ($count > 0) {
            return response()->json(
                [
                    'status' => true,
                    'data' => $eventBookings,
                    'message' => 'Upcoming Event Fetched Sucessfully!',
                    'code' => '200',
                ],
                200,
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Event Not Found!',
                    'code' => '404',
                ],
                404,
            );
        }
    }

    /**
     * Get details of a specific Event Food.
     *
     * This function retrieves details of a specific Event food from the database
     * based on the provided Event food ID.
     *
     * @param  int  $eventId The ID of the Event
     * @return JsonResponse
     */
    public function singleEventBooking($eventBookingId): JsonResponse
    {
        // Get the Event Booking data
        $eventBookingDetail = EventBooking::with('event', 'user')
            ->where('user_id', Auth::guard('api')->user()->id)
            ->where('id', $eventBookingId)
            ->first();
        // dd($eventBookingDetail);

        if ($eventBookingDetail) {
            return response()->json(
                [
                    'status' => true,
                    'data' => $eventBookingDetail,
                    'message' => 'Event Booking detail Fetched Sucessfully!',
                    'code' => '200',
                ],
                200,
            );
        } else {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Event Booking Not Found!',
                    'code' => '404',
                ],
                404,
            );
        }
    }

    /**
     * Update an existing Event Booking status which is Cancel Booking = 3.
     *
     * This function updates Event Booking Status in the database based on the provided data.
     * It validates the status then
     * updates the corresponding event Booking record in the database.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function cancelBooking(Request $request): JsonResponse
    {
        // Validation the input data
        $validator = Validator::make($request->all(), [
            'event_booking_id' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json(
                [
                    'status' => false,
                    'message' => $validator->errors(),
                    'code' => '422',
                ],
                422,
            );
        }

        // Store data in database
        try {
            // Find The Event
            $eventBooking = EventBooking::where('user_id', Auth::guard('api')->user()->id)
                ->where('id', $request->event_booking_id)
                ->first();

            if ($eventBooking) {
                $eventBooking->delete();

                // Return success response
                return response()->json(
                    [
                        'status' => true,
                        'message' => 'Event Booking Cancel successfully.',
                        'data' => $eventBooking,
                        'code' => '200',
                    ],
                    200,
                );
            } else {
                // Return error response if Event not found
                return response()->json(
                    [
                        'status' => false,
                        'message' => 'Invalid Event Booking ',
                        'code' => '404',
                    ],
                    404,
                );
            }
        } catch (Exception $e) {
            // Return error response if an exception occurs
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Something went wrong',
                    'code' => '500',
                ],
                500,
            );
        }
    }

    /**
     * Update an existing Event Booking status which is approve = 1 and rejected = 2 Booking.
     *
     * This function updates Event Booking Status in the database based on the provided data.
     * It validates the status then
     * updates the corresponding event Booking record in the database.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function bookingStatus(Request $request): JsonResponse
    {
        // Validation the input data
        $validator = Validator::make($request->all(), [
            'event_booking_id' => 'required|integer|exists:event_bookings,id',
            'booking_status' => 'required|integer|in:0,1,2',
        ]);
        if ($validator->fails()) {
            return response()->json(
                [
                    'status' => false,
                    'message' => $validator->errors(),
                    'code' => '422',
                ],
                422,
            );
        }

        // Update Status data in database
        try {
            // Find The Event Booking
            $eventBooking = EventBooking::where('id', $request->event_booking_id)->first();
            // dd($eventBooking);

            if ($eventBooking) {
                $eventBooking->booking_status = $request->booking_status;
                $eventBooking->save();

                if ($eventBooking) {
                    return response()->json(
                        [
                            'status' => true,
                            'message' => 'Event Booking Status Updated Successfull',
                            'data' => $eventBooking,
                            'code' => '200',
                        ],
                        200,
                    );
                } else {
                    return response()->json(
                        [
                            'status' => false,
                            'message' => 'Something went wrong',
                            'code' => '500',
                        ],
                        500,
                    );
                }
            } else {
                // Return error response if event not found
                return response()->json(
                    [
                        'status' => false,
                        'message' => 'Event food not found',
                        'code' => '404',
                    ],
                    404,
                );
            }
        } catch (Exception $e) {
            // Return error response if an exception occurs
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Something went wrong',
                    'code' => '500',
                ],
                500,
            );
        }
    }

    /**
     * Review Pending Booking List for specific user
     * @param Request $request
     * @return JsonResponse
     */
    public function ReviewPendingList(Request $request): JsonResponse
    {
        $eventBooking = EventBooking::where('user_id', auth('api')->user()->id)
            ->with('event')
            ->where('booking_status', '1')
            ->where('instagram_link', null)
            ->where('tiktok_link', null)
            ->where('youtube_link', null)
            ->get();

        if ($eventBooking) {
            return response()->json(
                [
                    'status' => true,
                    'data' => $eventBooking,
                    'message' => 'Not Reviewed Event Fetched Successfully!',
                    'code' => '200',
                ],
                200,
            );
        } else {
            return response()->json(
                [
                    'status' => true,
                    'data' => $eventBooking,
                    'message' => 'No Not Reviewed Event Found!',
                    'code' => '200',
                ],
                200,
            );
        }
    }
}
