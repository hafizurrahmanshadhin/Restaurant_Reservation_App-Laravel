<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Report::with(['owner', 'user', 'event', 'eventBooking'])->latest();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('owner_name', function ($data) {
                    return $data->owner->first_name ?? 'No owner';
                })
                ->addColumn('user_name', function ($data) {
                    return $data->user->first_name ?? 'No user';
                })
                ->addColumn('event_name', function ($data) {
                    return $data->event->event_name ?? 'No user';
                })
                ->addColumn('status', function ($data) {
                    // Initialize $status with the default value
                    $status = 'N/A';

                    // Check if the user has the 'status storyboard' permission
                    $status = '<div class="switch">';
                    $status .= '<input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" ' . ($data->status == 'unsuspend' ? 'checked' : '') . ' class="" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status">';
                    $status .= '<label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label>';
                    $status .= '</div>';

                    return $status;
                })
                ->addColumn('description', function ($data) {
                    return '<button class="btn btn-primary btn-sm view-description" onclick="fetchReportDescription(' . $data->id . ')">View Description</button>';
                })
                ->rawColumns(['owner_name', 'user_name', 'description', 'status'])
                ->make(true);
        }
        return view('Backend.layout.report.index');
    }

    public function getReportDescription($reportId)
    {
        // Retrieve the report based on $reportId
        $report = Report::findOrFail($reportId);

        // Return the report description as JSON response
        return response()->json([
            'description' => $report->description,
        ]);
    }

    // public function status($id)
    // {
    //         $data = Report::where('id', $id)->first();
    //         // Check Item Current Status
    //         if ($data->status == "unsuspend") {
    //             $data->status = 'suspend';
    //             $data->save();
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Suspended Successfully.',
    //                 'data' => $data,
    //             ]);
    //         } else {
    //             $data->status = 'unsuspend';
    //             $data->save();
    //             return response()->json([
    //                 'success' => true,
    //                 'message' => 'Unsuspend Successfully.',
    //                 'data' => $data,
    //             ]);
    //         }

    // }

    // public function status($id)
    // {
    //     $data = Report::findOrFail($id);
    //     $user = $data->user;

    //     // Check Item Current Status
    //     if ($data->status == 'unsuspend') {
    //         $data->status = 'suspend';
    //         if ($user) {
    //             $user->suspend_status = 'suspended';
    //             $user->save();
    //         }
    //         $data->save();
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Suspended Successfully.',
    //             'data' => $data,
    //         ]);
    //     } else {
    //         $data->status = 'unsuspend';
    //         if ($user) {
    //             $user->suspend_status  = 'unsuspend'; // Assuming 'active' is the default status for unsuspended users
    //             $user->save();
    //         }
    //         $data->save();
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Unsuspend Successfully.',
    //             'data' => $data,
    //         ]);
    //     }
    // }

    public function status($id)
    {
        $data = Report::findOrFail($id);
        $user = $data->user;

        // Check Item Current Status
        if ($data->status == 'unsuspend') {
            $data->status = 'suspend';
            if ($user) {
                $user->suspend_status = 'suspended'; // Ensure the value is a string
                $user->save();
            }
            $data->save();
            return response()->json([
                'success' => true,
                'message' => 'Suspended Successfully.',
                'data' => $data,
            ]);
        } else {
            $data->status = 'unsuspend';
            if ($user) {
                $user->suspend_status = 'unsuspend'; // Ensure the value is a string
                $user->save();
            }
            $data->save();
            return response()->json([
                'success' => true,
                'message' => 'Unsuspend Successfully.',
                'data' => $data,
            ]);
        }
    }
}
