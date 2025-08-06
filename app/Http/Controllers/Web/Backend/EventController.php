<?php

namespace App\Http\Controllers\Web\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\Province;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class EventController extends Controller {
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Event::with('province', 'category', 'user')->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('province', function ($data) {
                    return $data->province->name ?? 'N/A';
                })

                ->addColumn('event_image', function ($data) {
                    $img = $data->event_image != null ? asset($data->event_image) : asset('images/default.jpg');
                    return '<img src="' . $img . '" class="avatar-img" alt="image">';
                })
                ->addColumn('event_date_time', function ($data) {
                    $time = Carbon::parse($data->event_date)->format('h:i A');
                    return "<badge class=''>" . Carbon::parse($data->event_date)->format('d M, Y') . ' at ' . $time . "</badge>";
                })
                ->addColumn('allowed_person', function ($data) {
                    return "<badge class=''>" . $data->allowed_person . "</badge>";
                })
                ->addColumn('tag', function ($data) {
                    return "<badge class=''>" . $data->tag . "</badge>";
                })
                ->addColumn('event_link', function ($data) {
                    return "<a href='" . $data->event_link . "' target='_blank'><i class='fa-solid fa-link'></i></a>";
                })
                ->addColumn('last_deadline', function ($data) {
                    $time = Carbon::parse($data->last_deadline_time)->format('h:i A');
                    return "<badge class=''>" . Carbon::parse($data->last_deadline_date)->format('d M, Y') . ' at ' . $time . "</badge>";
                })
                ->addColumn('task_deadline', function ($data) {
                    $time = Carbon::parse($data->task_deadline_time)->format('h:i A');
                    return "<badge class=''>" . Carbon::parse($data->task_deadline_date)->format('d M, Y') . ' at ' . $time . "</badge>";
                })
                ->addColumn('rating', function ($data) {
                    return "<badge class=''>" . $data->event_rating . "</badge>";
                })
                ->addColumn('status', function ($data) {
                    $status = '<div style="display: flex;justify-content: center;margin-bottom: 8px;">';

                    // Dropdown HTML
                    $status .= '<select class="form-select" onchange="ShowAlertForChangeStatus(' . $data->id . ', this.value)" style="width: 120px;">';
                    $status .= '<option value="0"' . ($data->status == '0' ? ' selected' : '') . '>Pending</option>';
                    $status .= '<option value="1"' . ($data->status == '1' ? ' selected' : '') . '>Approve</option>';
                    $status .= '<option value="2"' . ($data->status == '2' ? ' selected' : '') . '>Rejected</option>';
                    $status .= '</select>';
                    $status .= '</div>';

                    return $status;
                })

                ->addColumn('action', function ($data) {
                    $editButton   = '';
                    $deleteButton = '';

                    if ($data->user->role === 'admin') {
                        $editButton = '<a href="' . route('event.edit', ['id' => $data->id]) . '" type="button" class="btn btn-success text-white" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>';

                        $deleteButton = '<a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>';
                    }
                    $buttons = '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">' . $editButton . $deleteButton . '</div>';
                    return $buttons;
                })

                ->rawColumns(['event_image', 'event_date_time', 'task_deadline', 'allowed_person', 'tag', 'event_link', 'last_deadline', 'rating', 'action', 'status'])
                ->make(true);
        }
        return view('Backend.layout.event.index');
        //! badge badge-primary   this class is not working
    }

    public function create() {
        $categories = Category::where('status', '1')->get();
        $provinces  = Province::where('status', '1')->get();
        return view('Backend.layout.event.create', compact('categories', 'provinces'));
    }

    public function store(Request $request) {
        // Validate incoming request data
        $validator = Validator::make($request->all(), [
            'category_id'                      => 'required|integer|exists:categories,id',
            'event_name'                       => 'required|string',
            'event_image'                      => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'location_city'                    => 'required|string',
            'event_description'                => 'required|string',
            'allowed_person'                   => 'required|integer|in:1,2,3',
            'age_limitation'                   => 'required|string',
            'note'                             => 'nullable|string',
            'note_describe'                    => 'nullable|string',
            'tag'                              => 'required|string',
            'event_link'                       => 'required|url',
            'event_date'                       => 'required|date',
            'event_time'                       => 'required|date_format:H:i',
            'last_deadline_date'               => 'required|date|after_or_equal:event_date',
            'last_deadline_time'               => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    // Combine last_deadline_date and last_deadline_time
                    $deadlineDateTime = $request->input('last_deadline_date') . ' ' . $value;

                    // Combine event_date and event_time
                    $eventDateTime = $request->input('event_date') . ' ' . $request->input('event_time');

                    // Check if last_deadline_datetime is after event_datetime
                    if (strtotime($deadlineDateTime) <= strtotime($eventDateTime)) {
                        $fail('The last deadline time must be after the event time when the dates are the same.');
                    }
                },
            ],
            'tiktok_follower_limitation'       => 'required|numeric',
            'submit_short_video_tiktok'        => 'boolean',
            'submit_short_video_youtube'       => 'boolean',
            'instragram_follower_limitation'   => 'required|numeric',
            'submit_short_video_instragram'    => 'boolean',
            'subscriber_limitation'            => 'required|numeric',
            'gender_qualification'             => 'boolean',
            'age_qualification'                => 'boolean',
            'subscribe_qualification'          => 'boolean',
            'task_deadline_date'               => 'required|date|before:event_date',
            'task_deadline_time'               => 'required|date_format:H:i',
            'instagram_follower_qualification' => 'nullable|boolean',
            'tiktok_follower_qualification'    => 'nullable|boolean',
            'province_id'                      => 'required|numeric|exists:provinces,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $event                                   = new Event();
            $event->user_id                          = auth()->id();
            $event->category_id                      = $request->category_id;
            $event->event_name                       = $request->event_name;
            $event->location_city                    = $request->location_city;
            $event->event_description                = $request->event_description;
            $event->event_date                       = $request->event_date;
            $event->event_time                       = $request->event_time;
            $event->allowed_person                   = $request->allowed_person;
            $event->age_limitation                   = $request->age_limitation;
            $event->note                             = $request->note;
            $event->note_describe                    = $request->note_describe;
            $event->tag                              = $request->tag;
            $event->event_link                       = $request->event_link;
            $event->last_deadline_date               = $request->last_deadline_date;
            $event->last_deadline_time               = $request->last_deadline_time;
            $event->tiktok_follower_limitation       = $request->tiktok_follower_limitation;
            $event->submit_short_video_tiktok        = $request->has('submit_short_video_tiktok');
            $event->submit_short_video_youtube       = $request->has('submit_short_video_youtube');
            $event->submit_short_video_instragram    = $request->has('submit_short_video_instragram');
            $event->instragram_follower_limitation   = $request->instragram_follower_limitation;
            $event->subscriber_limitation            = $request->subscriber_limitation;
            $event->gender_qualification             = $request->has('gender_qualification');
            $event->age_qualification                = $request->has('age_qualification');
            $event->subscribe_qualification          = $request->has('subscribe_qualification');
            $event->event_contact_number             = $request->event_contact_number;
            $event->event_rating                     = $request->event_rating;
            $event->task_deadline_date               = $request->task_deadline_date;
            $event->task_deadline_time               = $request->task_deadline_time;
            $event->instagram_follower_qualification = $request->has('instagram_follower_qualification');
            $event->tiktok_follower_qualification    = $request->has('tiktok_follower_qualification');
            $event->province_id                      = $request->province_id;

            // random string generator
            $randomString = Str::random(20);
            // upload Image
            if ($request->has('event_image')) {
                // Image store in local
                $eventImage         = Helper::fileUpload($request->file('event_image'), 'event', $request->event_image . '_' . $randomString);
                $event->event_image = $eventImage;
                $event->event_image = $eventImage;
            }

            $event->save();

            return redirect()->route('event.index')->with('t-success', 'Event created successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id) {
        $event      = Event::findOrFail($id);
        $categories = Category::where('status', '1')->get();
        $provinces  = Province::where('status', '1')->get();

        // if ($event->user->role !== 'admin') {
        //     return redirect()->route('event.index')->with('t-error', 'You are not authorized to edit this event.');
        // }

        return view('Backend.layout.event.update', compact('event', 'categories', 'provinces'));
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'event_id'                         => 'required',
            'category_id'                      => 'nullable|integer|exists:categories,id',
            'event_name'                       => 'nullable|string',
            'event_image'                      => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'location_city'                    => 'nullable|string',
            'event_description'                => 'nullable|string',
            'allowed_person'                   => 'nullable|integer|in:1,2,3',
            'age_limitation'                   => 'nullable|string',
            'note'                             => 'nullable|string',
            'note_describe'                    => 'nullable|string',
            'tag'                              => 'nullable|string',
            'event_link'                       => 'nullable|url',
            'event_date'                       => 'nullable|date',
            'event_time'                       => 'nullable',
            'last_deadline_date'               => 'nullable|date|after_or_equal:event_date',
            'last_deadline_time'               => [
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
            'tiktok_follower_limitation'       => 'nullable|numeric',
            'submit_short_video_tiktok'        => 'boolean',
            'submit_short_video_youtube'       => 'boolean',
            'instragram_follower_limitation'   => 'nullable|numeric',
            'submit_short_video_instragram'    => 'boolean',
            'subscriber_limitation'            => 'nullable|numeric',
            'gender_qualification'             => 'boolean',
            'age_qualification'                => 'boolean',
            'subscribe_qualification'          => 'boolean',
            'task_deadline_date'               => 'nullable|date|before:event_date',
            'task_deadline_time'               => 'nullable|date_format:H:i',
            'instagram_follower_qualification' => 'nullable|boolean',
            'tiktok_follower_qualification'    => 'nullable|boolean',
            'province_id'                      => 'nullable|numeric|exists:provinces,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $id = $request->event_id;

        try {
            $event                                   = Event::findOrFail($id);
            $event->category_id                      = $request->category_id;
            $event->event_name                       = $request->event_name;
            $event->location_city                    = $request->location_city;
            $event->event_description                = $request->event_description;
            $event->event_date                       = $request->event_date;
            $event->event_time                       = $request->event_time;
            $event->allowed_person                   = $request->allowed_person;
            $event->age_limitation                   = $request->age_limitation;
            $event->note                             = $request->note;
            $event->note_describe                    = $request->note_describe;
            $event->tag                              = $request->tag;
            $event->event_link                       = $request->event_link;
            $event->last_deadline_date               = $request->last_deadline_date;
            $event->last_deadline_time               = $request->last_deadline_time;
            $event->tiktok_follower_limitation       = $request->tiktok_follower_limitation;
            $event->submit_short_video_tiktok        = $request->has('submit_short_video_tiktok');
            $event->submit_short_video_youtube       = $request->has('submit_short_video_youtube');
            $event->submit_short_video_instragram    = $request->has('submit_short_video_instragram');
            $event->instragram_follower_limitation   = $request->instragram_follower_limitation;
            $event->subscriber_limitation            = $request->subscriber_limitation;
            $event->gender_qualification             = $request->has('gender_qualification');
            $event->age_qualification                = $request->has('age_qualification');
            $event->subscribe_qualification          = $request->has('subscribe_qualification');
            $event->event_contact_number             = $request->event_contact_number;
            $event->event_rating                     = $request->event_rating;
            $event->task_deadline_date               = $request->task_deadline_date;
            $event->task_deadline_time               = $request->task_deadline_time;
            $event->instagram_follower_qualification = $request->has('instagram_follower_qualification');
            $event->tiktok_follower_qualification    = $request->has('tiktok_follower_qualification');
            $event->province_id                      = $request->province_id;

            // Random string generator
            $randomString = Str::random(20);

            // Upload image
            if ($request->has('event_image')) {
                $eventImage         = Helper::fileUpload($request->file('event_image'), 'event', $randomString);
                $event->event_image = $eventImage;
            }

            // Remove old image and upload new image
            if ($request->has('event_image')) {
                // Remove old image if exists
                if ($event->event_image) {
                    if (file_exists($event->event_image)) {
                        @unlink($event->event_image);
                    }
                }
                // Upload new image
                $eventImage         = Helper::fileUpload($request->file('event_image'), 'event', $randomString);
                $event->event_image = $eventImage;
            }

            $event->save();

            return redirect()->route('event.index')->with('t-success', 'Event updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function updateStatus(Request $request) {
        $event = Event::find($request->id);
        if (!$event) {
            return response()->json(['error' => 'Event not found'], 404);
        }

        $event->status = $request->status;
        $event->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
        ]);
    }

    public function destroy(Request $request, $id) {
        $event = Event::findOrFail($id);

        // if ($event->user->role !== 'admin') {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'You are not authorized to delete this event.',
        //     ], 403);
        // }

        if (file_exists($event->event_image)) {
            @unlink($event->event_image);
        }
        $event->delete();
        return response()->json([
            'success' => true,
            'message' => 'Item Deleted Successfully.',
        ]);
    }
}
