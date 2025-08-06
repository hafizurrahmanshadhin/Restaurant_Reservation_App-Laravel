<?php

namespace App\Http\Controllers\Api\Frontend;

// use PDF;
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
use App\Notifications\NewNotification;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class OwnerEventBookingController extends Controller
{
    /**
     * Display a list of event Booking Upcoming Records.
     *
     * This function retrieves a list of event Booking Upcoming Records from the database,
     * with each page containing a specified number of items.
     * It also provides in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function upcomingRecords()
    {

        $eventDetail = Event::where('event_date', '>=', Carbon::today()->toDateString())
            ->where('user_id', Auth::guard('api')->user()->id)
            ->get();
        // dd($eventDetail);
        // Count for Existence
        $count = $eventDetail->count();

        if ($count > 0) {
            return response()->json([
                'status' => true,
                'data' => $eventDetail,
                'message' => 'Upcoming Event Fetched Sucessfully!',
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
     * Display a list of event Booking Past Records.
     *
     * This function retrieves a list of event Booking Past Records from the database,
     * with each page containing a specified number of items.
     * It also provides in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function pastRecords()
    {
        // Get EventBooking data with associated Event where event_date is in the future
        $eventDetail = Event::where('event_date', '<', Carbon::today()->toDateString())
            ->where('user_id', Auth::guard('api')->user()->id)
            ->get();
        // dd($eventDetail);

        // Count for Existence
        $count = $eventDetail->count();

        if ($count > 0) {
            return response()->json([
                'status' => true,
                'data' => $eventDetail,
                'message' => 'Upcoming Event Fetched Sucessfully!',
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
     * Display a list of Event Booking Participants Records.
     *
     * This function retrieves a list of event Booking Participants Records from the database,
     * with each page containing a specified number of items.
     * It also provides in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function eventParticipants($eventId)
    {
        // Get the Event Booking data
        $eventDetail = EventBooking::with('event')
            ->where('event_id', $eventId)->first();
        // dd($eventDetail);

        $userDetail = EventBooking::with('user')
            ->where('event_id', $eventId)->get();
        // dd($userDetail);

        if ($eventDetail && $userDetail) {
            return response()->json([
                'status' => true,
                'data' => $eventDetail,
                'user' => $userDetail,
                'message' => 'Event Participant Fetched Sucessfully!',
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
     * @param  \Illuminate\Http\Request
     * @return \Illuminate\Http\JsonResponse
     */
     public function bookingStatus(Request $request)
     {
        // Validation the input data
        $validator = Validator::make($request->all(), [
            'event_booking_id' => 'required|integer|exists:event_bookings,id',
            'booking_status' => 'required|integer|in:0,1,2',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => '422',
            ], 422);
        }

             // Find The Event Booking
        $eventBooking = EventBooking::where('id', $request->event_booking_id)->with('user', 'event')->first();

        if ($eventBooking) {

            if ($request->booking_status == 1) {
                // Generate a QR code in SVG format
                $svgCode = QrCode::size(300)
                    ->format('svg')
                    ->generate($eventBooking->event_book_id_code);

                // Generate PDF Start here
                $data = [
                    'user' => $eventBooking->user,
                    'event' => $eventBooking->event,
                    'idCode' => $eventBooking->event_book_id_code,
                    'qrcode' => '<img src="data:image/svg+xml;base64,' . base64_encode($svgCode) . '"  width="100" height="100" />',
                ];

                // Generate the PDF
                $pdf = PDF::loadView('pdf.my_pdf_view', $data);

                $directory = public_path('uploads/bookingPDF');

                // Create the directory if it doesn't exist
                if (!File::exists($directory)) {
                    File::makeDirectory($directory, 0777, true);
                }

                // Save the PDF
                $pdfName = '/' . Str::random(20) . 'event_booking_pdf.pdf';
                $pdf->save($directory . $pdfName);
                $pdfPath = 'uploads/bookingPDF' . $pdfName;

                // QR code generated
                // Your data to be encoded in the QR code
                $data = url('/' . $pdfPath);

                $eventBooking->event_qr_code = $svgCode;
                $eventBooking->event_book_invitation_pdf = $pdfPath;

                $eventBooking->booking_status = $request->booking_status;
                $eventBooking->save();

                // event owner notification
                $user = Auth::user();
                $notifyToUser = User::findOrFail($eventBooking->user_id);
                $message = $eventBooking->event->event_name. ' event owner '.auth()->user()->first_name. ' has accepted your request to join event.';

                $notifyToUser->notify(new NewNotification($message, $user, $eventBooking->id));
                $adminUsers = User::where('role', 'admin')->get();
                foreach ($adminUsers as $admin) {
                    $admin->notify(new NewNotification($message, $user, $eventBooking->id));
                }

                return response()->json([

                    'status' => true,
                    'message' => 'Event Booking Status Updated Successfull',
                    'eventRequst' => 'Owner has accepted User to join event',
                    'data' => $eventBooking,
                    'code' => '200',
                ], 200);


            } else {
                $eventBooking->booking_status = $request->booking_status;
                $eventBooking->save();

                // event owner notification
                $user = Auth::user();
                $notifyToUser = User::findOrFail($eventBooking->user_id);
                $message = $eventBooking->event->event_name. ' event owner '.auth()->user()->first_name. ' has rejected your request to join event.';
                $notifyToUser->notify(new NewNotification($message, $user, $request->event_booking_id));

                return response()->json([
                    'status' => false,
                    'message' => 'something went wrong',
                    'eventRequst' => 'Owner has rejected User to join event',
                    'data' => $eventBooking,
                    'code' => '200',
                ], 200);
            }


        } else {
            // Return error response if event not found
            return response()->json([
                'status' => false,
                'message' => 'Event not found',
                'code' => '404',
            ], 404);
        }

     }

    /**
     * Scan Code data for
     * Booking confirmation
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function bookingConfirmation(Request $request)
    {
        // Validation the input data
        $validator = Validator::make($request->all(), [
            'booking_code' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => '422',
            ], 422);
        }

        $booking = EventBooking::where('event_book_id_code', $request->booking_code)->first();
        if ($booking) {
            return response()->json([
                'status' => true,
                'data' => $booking,
                'code' => '200',
                'message' => 'Valid Booking Confirmation',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'data' => [],
                'code' => '404',
                'message' => 'Invalid Booking Confirmation',
            ], 404);
        }
    }

}
