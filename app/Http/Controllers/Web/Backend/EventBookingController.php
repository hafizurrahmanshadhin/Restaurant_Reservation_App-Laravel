<?php

namespace App\Http\Controllers\Web\Backend;

use Carbon\Carbon;
use App\Models\EventBooking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class EventBookingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = EventBooking::with('event', 'user')->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('event_booking_date_time', function ($data) {
                    return Carbon::parse($data->event_booking_date_time)->format('d-m-Y h:i A');
                })
                ->addColumn('event_book_invitation_pdf', function ($data) {
                    return '<a class="list-button btn btn-dark btn-sm" href="' . asset($data->event_book_invitation_pdf) . '" target="_blank" ><svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="12" height="12" x="0" y="0" viewBox="0 0 511.999 511.999" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M508.745 246.041c-4.574-6.257-113.557-153.206-252.748-153.206S7.818 239.784 3.249 246.035a16.896 16.896 0 0 0 0 19.923c4.569 6.257 113.557 153.206 252.748 153.206s248.174-146.95 252.748-153.201a16.875 16.875 0 0 0 0-19.922zM255.997 385.406c-102.529 0-191.33-97.533-217.617-129.418 26.253-31.913 114.868-129.395 217.617-129.395 102.524 0 191.319 97.516 217.617 129.418-26.253 31.912-114.868 129.395-217.617 129.395z" fill="#ffffff" opacity="1" data-original="#000000" class=""></path><path d="M255.997 154.725c-55.842 0-101.275 45.433-101.275 101.275s45.433 101.275 101.275 101.275S357.272 311.842 357.272 256s-45.433-101.275-101.275-101.275zm0 168.791c-37.23 0-67.516-30.287-67.516-67.516s30.287-67.516 67.516-67.516 67.516 30.287 67.516 67.516-30.286 67.516-67.516 67.516z" fill="#ffffff" opacity="1" data-original="#000000" class=""></path></g></svg></a>';
                })
                ->addColumn('event_qr_code', function ($data) {
                    return "<div class='qrcode-list-wrapper'>$data->event_qr_code</div>";
                })
                ->addColumn('instagram_link', function ($data) {
                    $_data = '<a href="' . ($data->instagram_link != null ? asset($data->instagram_link) : 'javascript:void(0)') . '" target="_blank" class="btn btn-primary btn-sm"><i class="fa-regular fa-eye"></i></a>';
                    return $_data;
                })
                
                ->addColumn('tiktok_link', function ($data) {
                    return '<a href="' . ($data->tiktok_link != null ? asset($data->tiktok_link) : 'javascript:void(0)') . '" target="_blank" class="btn btn-success btn-sm"><i class="fa-regular fa-eye"></i></a>';
                })
                
                ->addColumn('youtube_link', function ($data) {
                    return '<a href="' . ($data->youtube_link != null ? asset($data->youtube_link) : 'javascript:void(0)') . '" target="_blank" class="btn btn-danger btn-sm"><i class="fa-regular fa-eye"></i></a>';
                })
                

                ->addColumn('status', function ($data) {
                    // Initialize $status with the default value
                    $status = '<select class="form-select" name="status" aria-label="Default select example">
                        <option value="1" ' . ($data->status == '0' ? 'selected' : '') . '>Pending</option>
                        <option value="2" ' . ($data->status == '1' ? 'selected' : '') . '>Approved</option>
                        <option value="3" ' . ($data->status == '2' ? 'selected' : '') . '>Rejected</option>
                    </select>';

                    return $status;
                })

                
                ->rawColumns(['event_booking_date_time','event_qr_code','event_book_invitation_pdf','instagram_link','tiktok_link','youtube_link', 'status'])
                ->make(true);
        }
        return view('Backend.layout.event-booking.index');

    }
}
