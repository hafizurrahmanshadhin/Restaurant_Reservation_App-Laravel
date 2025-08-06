<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class ApprovalRequestController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::where('role', 'owner')->latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('name', function ($data) {
                    $firstName = $data->first_name ?? '';
                    $sureName = $data->sure_name ?? '';
                    if (empty($firstName) && empty($sureName)) {
                        return 'Owner';
                    }
                    return trim($firstName . ' ' . $sureName);
                })
                ->addColumn('image', function ($data) {
                    $img = $data->image != null ? asset($data->image) : asset('images/default.jpg');
                    return '<img src="' . $img . '" class="avatar-img" alt="image">';
                })
                ->addColumn('status', function ($data) {
                    $status = '<div style="display: flex;justify-content: center;margin-bottom: 8px;">';

                    $status .= '<select class="form-select" onchange="ShowAlertForChangeStatus(' . $data->id . ', this.value)" style="width: 120px;">';
                    $status .= '<option value="0"' . ($data->status == '0' ? ' selected' : '') . '>Pending</option>';
                    $status .= '<option value="1"' . ($data->status == '1' ? ' selected' : '') . '>Approve</option>';
                    $status .= '</select>';
                    $status .= '</div>';

                    return $status;
                })
                ->rawColumns(['name', 'image', 'status'])
                ->make();
        }
        return view('Backend.layout.approval_request.index');
    }

    public function UpdateApprovalRequestStatus(Request $request)
    {
        $user = User::find($request->id);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $user->status = $request->status;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
        ]);
    }
}
