<?php

namespace App\Http\Controllers\Api\Backend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventBooking;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        // Check if the authenticated user is the owner of the event
        $event = Event::find($request->event_id);
        if (!$event) {
            return response()->json(
                [
                    'message' => 'Event not available.',
                ],
                404,
            );
        }
        if ($event->user_id !== Auth::id()) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'You are not the owner of this event.',
                    'code' => '403',
                ],
                403,
            );
        }

        // Check if the user has booked the event
        $eventBooking = EventBooking::where('id', $request->event_booking_id)
            ->where('event_id', $request->event_id)
            ->where('user_id', $request->user_id)
            ->first();

        if (!$eventBooking) {
            return response()->json(
                [
                    'status' => true,
                    'message' => 'The user has not booked this event.',
                    'code' => '403',
                ],
                403,
            );
        }

        // Check if the report already exists for this event and user
        $existingReport = Report::where('event_id', $request->event_id)
            ->where('user_id', $request->user_id)
            ->where('event_bookings_id', $request->event_booking_id)
            ->exists();

        if ($existingReport) {
            return response()->json(
                [
                    'message' => 'You have already reported this user for this event.',
                ],
                200,
            );
        }

        $report = new Report();
        $report->owner_id = Auth::id(); // The reporter (owner) is authenticated
        $report->user_id = $request->user_id;
        $report->event_id = $request->event_id;
        $report->event_bookings_id = $request->event_booking_id;
        $report->description = $request->description;
        $report->save();

        return response()->json(
            [
                'message' => 'Report submitted successfully.',
                'report' => $report,
            ],
            201,
        );
    }

    public function index()
    {
        $reports = Report::with(['owner', 'user', 'event', 'eventBooking'])
            ->get()
            ->map(function ($report) {
                return [
                    'id' => $report->id,
                    'owner_id' => $report->owner_id,
                    'owner_name' => $report->owner->first_name,
                    'report_descriptions' => $report->description,
                    'user_id' => $report->user_id,
                    'user_name' => $report->user->first_name,
                    'event_id' => $report->event_id,
                    'event_name' => $report->event->event_name,
                    'event_booking_id' => $report->event_bookings_id,
                ];
            });

        return response()->json(
            [
                'message' => 'Report List.',
                'reports' => $reports,
            ],
            200,
        );
    }
}
