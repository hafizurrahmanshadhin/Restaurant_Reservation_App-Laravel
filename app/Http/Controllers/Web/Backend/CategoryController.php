<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\User;
use App\Helper\Helper;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{

    public function index(Request $request)
    {
            if ($request->ajax()) {
                $data = Category::latest();

                
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('image', function ($data) {
                        $img = $data->categories_thumbnail != null ? asset($data->categories_thumbnail) : asset('images/default.jpg');
                        return '<img src="' . $img . '" class="avatar-img" alt="image">';
                    })
                    ->addColumn('status', function ($data) {
                        // Initialize $status with the default value
                        $status = 'N/A';

                        // Check if the user has the 'status storyboard' permission
                            $status = '<div class="switch">';
                            $status .= '<input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" ' . ($data->status == "1" ? 'checked' : '') . ' class="" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status">';
                            $status .= '<label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label>';
                            $status .= '</div>';

                        return $status;
                    })

                    ->addColumn('action', function ($data) {
                        $editButton = '';
                        $deleteButton = '';

                        // Check if the user has the 'edit category' permission
                       
                            $editButton = '<a href="' . route('category.edit', $data->id) . '" type="button" class="btn btn-success text-white" title="Edit">
                                              <i class="fa-solid fa-pen"></i>
                                          </a>';
                      

                        // Check if the user has the 'delete category' permission
                       
                            $deleteButton = '<a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>';
                        

                        // Combine the edit and delete buttons
                        $buttons = '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">' . $editButton . $deleteButton . '</div>';

                        return $buttons;
                    })
                    ->rawColumns(['image', 'status', 'action'])
                    ->make(true);
            }
            return view('Backend.layout.category.index');

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
            return view('Backend.layout.category.create');
    }

    /**
     * Store data in database
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        try {
            // Store Category
            $data = new Category();
            $data->categories = $request->title;
            if ($request->hasFile('image')) {
                $ranstr = Str::random(30);
                $data->categories_thumbnail = Helper::fileUpload($request->image, 'category', $request->title . '-' . $ranstr);
            }
            $data->save();
            return redirect()->route('category.index')->with('t-success', 'Category Added Successfully');
        } catch (\Exception $e) {
            return redirect()->route('category.index')->with('t-error', $e->getMessage());
        }
    }

    /**
     * Get Selected item data
     *
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {
            $category = Category::findOrFail($id);

            return view('Backend.layout.category.update', compact('category'));
    }

    /**
     * Update the selected item data
     *
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request)
    {
            // Validation the data
            $request->validate([
                'title' => 'required|string|max:100',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            try {
                // Store Category
                $data = Category::findOrFail($request->id);
                $data->categories = $request->title;
                if ($request->hasFile('image')) {
                    $ranstr = Str::random(30);
                    if (file_exists($data->image)) {
                        @unlink($data->image);
                    }
                    $data->categories_thumbnail = Helper::fileUpload($request->image, 'category', $request->title . '-' . $ranstr);
                }
                $data->save();
                return redirect()->route('category.index')->with('t-success', 'Category Upated Successfully');
            } catch (\Exception $e) {
                return redirect()->route('category.index')->with('t-error', $e->getMessage());
            }
        
    }

    /**
     * Change Data the specified resource from storage.
     *
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function status($id)
    {
            $data = Category::where('id', $id)->first();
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

    /**
     * Delete the selected item
     *
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request, $id)
    {
            $category = Category::findOrFail($id);
            if (file_exists($category->categories_thumbnail)) {
                @unlink($category->categories_thumbnail);
            }
            $category->delete();
            return response()->json([
                'success' => true,
                'message' => 'Item Deleted Successfully.',
            ]);
    }
}
