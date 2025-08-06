<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\AdminAdvertisment;
use App\Models\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use App\Helper\Helper;
use Illuminate\Support\Facades\File;


class AdminAdvertisementController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = AdminAdvertisment::with('category')->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('category_name', function ($data) {
                    return $data->category->categories ?? 'N/A';
                })
                ->addColumn('advertisment_image', function ($data) {
                    $img = $data->advertisment_image != null ? asset($data->advertisment_image) : asset('images/default.jpg');
                    return '<img src="' . $img . '" class="avatar-img" alt="image">';
                })
                ->addColumn('description', function ($data) {
                    $description = $data->description;
                    if ($description == null) {
                        return '<p>Not Available</p>';
                    } else {
                        $shortDescription = strlen($description) > 20 ? substr($description, 0, 20) . '...' : $description;
                        return '<p>' . $shortDescription . '</p>';
                    }
                })
                ->addColumn('status', function ($data) {
                    // Initialize $status with the default value
                    $status = 'N/A';

                    // Check if the user has the 'status storyboard' permission
                    $status = '<div class="switch">';
                    $status .= '<input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" ' . ($data->status == '1' ? 'checked' : '') . ' class="" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status">';
                    $status .= '<label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label>';
                    $status .= '</div>';

                    return $status;
                })

                ->addColumn('action', function ($data) {
                    $editButton = '';
                    $deleteButton = '';

                    // Check if the user has the 'edit category' permission

                    $editButton =
                        '<a href="' .
                        route('advertise.edit', $data->id) .
                        '" type="button" class="btn btn-success text-white" title="Edit">
                                              <i class="fa-solid fa-pen"></i>
                                          </a>';

                    // Check if the user has the 'delete category' permission

                    $deleteButton =
                        '<a href="#" onclick="showDeleteConfirm(' .
                        $data->id .
                        ')" type="button" class="btn btn-danger text-white" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>';

                    // Combine the edit and delete buttons
                    $buttons = '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">' . $editButton . $deleteButton . '</div>';

                    return $buttons;
                })
                ->rawColumns(['advertisment_image', 'action','status','description','category_name'])
                ->make(true);
        }
        return view('Backend.layout.advertise.index');
    }

    public function create()
    {
        $categories = Category::all();
        return view('Backend.layout.advertise.create',compact('categories'));
    }

    public function store(Request $request)
    {
        //dd($request->all());
        // Validate the input data
        $request->validate([
            'post_title' => 'required|string',
            'category_id' =>'required',
            'description' => 'string|nullable',
            'advertisment_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        // random string generator
        $randomString = Str::random(20);

        // upload Image
        if ($request->has('advertisment_image')) {
            // Image store in local
            $advertiseImage = Helper::fileUpload($request->file('advertisment_image'), 'post/image', $request->advertisment_image . '_' . $randomString);
        }

        try {
            $adminAdvertise = new AdminAdvertisment();
            $adminAdvertise->user_id = auth()->user()->id;
            $adminAdvertise->category_id = $request->category_id;
            $adminAdvertise->post_title = $request->post_title;
            $adminAdvertise->description = $request->description;
            $adminAdvertise->advertisment_image = $advertiseImage?? 'uploads/post/image/default_post_thumbnail_image.jpg';
            $adminAdvertise->save();
            return redirect()->route('advertise.index')->with('t-success', 'Advertise Added Successfully');
        } catch (\Exception $e) {
            return redirect()->route('advertise.index')->with('t-error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $categories = Category::all();
        $advertise = AdminAdvertisment::findOrFail($id);

        return view('Backend.layout.advertise.update', compact('advertise', 'categories'));
    }

    public function update(Request $request)
    {
        // Validation
        //dd($request->all());
        $request->validate([
            'advertise_id' => 'required|integer',
            'category_id' =>'required',
            'post_title' => 'required|string',
            'description' => 'string|nullable',
            'advertisment_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        // Store data in database
        try {
            // Find The Post
            $advertise = AdminAdvertisment::where('id', $request->advertise_id)->first();

            if ($advertise) {

                $advertise->post_title = $request->post_title;
                $advertise->category_id = $request->category_id;
                $advertise->description = $request->description;

                // random string generator
                $randomString = Str::random(20);


                // upload Image
                if ($request->has('advertisment_image')) {
                    // Remove Old thumbnail image
                    if (File::exists($advertise->advertisment_image) && $advertise->advertisment_image != 'uploads/post/image/default_post_thumbnail_image.jpg') {
                        File::delete($advertise->advertisment_image);
                    }
                    // Image store in local
                    $advertiseImage = Helper::fileUpload($request->file('advertisment_image'), 'post/image', $request->advertisment_image . '_' . $randomString);
                    $advertise->advertisment_image = $advertiseImage;
                }
                $advertise->save();
                return redirect()->route('advertise.index')->with('t-success', 'Advertise Updated Successfully');

                // Return success response
            }
        } catch (\Exception $e) {
            return redirect()->route('advertise.index')->with('t-error', $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        $advertise = AdminAdvertisment::findOrFail($id);
        // Remove Old video

        // Remove Old thumbnail image
        if ($advertise->advertisment_image) {
            if (File::exists($advertise->advertisment_image) && $advertise->advertisment_image != 'uploads/post/image/default_post_thumbnail_image.jpg') {
                File::delete($advertise->advertisment_image);
            }
        }
        $advertise->delete();

        return response()->json([
            'success' => true,
            'message' => 'Advertise Deleted Successfully.',
        ]);
    }

    public function status($id)
    {
            $data = AdminAdvertisment::where('id', $id)->first();
            // Check Item Current Status
            if ($data->status == "1") {
                $data->status = '0';
                $data->save();
                return response()->json([
                    'success' => false,
                    'message' => 'Unpublished Successfully.',
                    'data' => $data,
                ]);
            } else {
                $data->status = '1';
                $data->save();
                return response()->json([
                    'success' => true,
                    'message' => 'Published Successfully.',
                    'data' => $data,
                ]);
            }

    }



}
