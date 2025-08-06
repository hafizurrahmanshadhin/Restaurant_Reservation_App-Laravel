<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Province;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProvinceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Province::latest();

            return DataTables::of($data)
                ->addIndexColumn()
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

                    // Check if the user has the 'edit province' permission
                    $editButton = '<a href="' . route('province.edit', $data->id) . '" type="button" class="btn btn-success text-white" title="Edit">
                                              <i class="fa-solid fa-pen"></i>
                                          </a>';

                    // Check if the user has the 'delete province' permission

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
        return view('Backend.layout.province.index');

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Backend.layout.province.create');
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
            // Store province
            $data = new province();
            $data->name = $request->title;
            $data->save();
            return redirect()->route('province.index')->with('t-success', 'province Added Successfully');
        } catch (\Exception $e) {
            return redirect()->route('province.index')->with('t-error', $e->getMessage());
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
        $province = province::findOrFail($id);

        return view('Backend.layout.province.update', compact('province'));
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
        ]);

        try {
            // Store province
            $data = province::findOrFail($request->id);
            $data->name = $request->title;
            $data->save();
            return redirect()->route('province.index')->with('t-success', 'province Upated Successfully');
        } catch (\Exception $e) {
            return redirect()->route('province.index')->with('t-error', $e->getMessage());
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
        $data = province::where('id', $id)->first();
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
        $province = province::findOrFail($id);
        if (file_exists($province->categories_thumbnail)) {
            @unlink($province->categories_thumbnail);
        }
        $province->delete();
        return response()->json([
            'success' => true,
            'message' => 'Item Deleted Successfully.',
        ]);
    }
}
