<?php

namespace App\Http\Controllers\Web\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\AdminPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\File;

class PostController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = AdminPost::latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('post_thumbnail_image', function ($data) {
                    $img = $data->post_thumbnail_image != null ? asset($data->post_thumbnail_image) : asset('images/default.jpg');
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
                ->addColumn('post_video', function ($data) {
                    $img = $data->post_video != null ? asset($data->post_video) : asset('images/default.jpg');
                    return '<img src="' . $img . '" class="avatar-img" alt="image">';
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
                        route('post.edit', $data->id) .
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
                ->rawColumns(['post_thumbnail_image', 'action','status','description'])
                ->make(true);
        }
        return view('Backend.layout.post.index');
    }
    public function store(Request $request)
    {
        // dd($request->all());
        // Validate the input data
        $request->validate([
            'post_title' => 'required|string',
            'description' => 'string|nullable',
            'post_video' => 'nullable|file|mimetypes:video/mp4,video/mpeg,video/quicktime|max:102400',
            'post_thumbnail_image' => 'required|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        // random string generator
        $randomString = Str::random(20);

        if ($request->has('post_video')) {
            // video store in local
            $postVideo = Helper::fileUpload($request->file('post_video'), 'post/video', $request->post_video . '_' . $randomString);
        }

        // upload Image
        if ($request->has('post_thumbnail_image')) {
            // Image store in local
            $postImage = Helper::fileUpload($request->file('post_thumbnail_image'), 'post/image', $request->post_thumbnail_image . '_' . $randomString);
        }

        try {
            $adminPost = new AdminPost();
            $adminPost->user_id = auth()->user()->id;
            $adminPost->post_title = $request->post_title;
            $adminPost->description = $request->description;
            $adminPost->post_video = $postVideo ?? 'uploads/post/video/video_placeholder.mp4';
            $adminPost->post_thumbnail_image = $postImage ?? 'uploads/post/image/default_post_thumbnail_image.jpg';
            $adminPost->save();
            return redirect()->route('post.index')->with('t-success', 'Post Added Successfully');
        } catch (\Exception $e) {
            return redirect()->route('post.index')->with('t-error', $e->getMessage());
        }
    }

    public function create()
    {
        return view('Backend.layout.post.create');
    }

    public function edit($id)
    {
        $post = AdminPost::findOrFail($id);

        return view('Backend.layout.post.update', compact('post'));
    }

    public function update(Request $request)
    {
        // Validation
        // dd($request->all());
        $request->validate([
            'post_id' => 'required|integer',
            'post_title' => 'required|string',
            'description' => 'string|nullable',
            'post_video' => 'nullable|file|mimetypes:video/mp4,video/mpeg,video/quicktime|max:102400',
            'post_thumbnail_image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        // Store data in database
        try {
            // Find The Post
            $post = AdminPost::where('id', $request->post_id)->first();

            if ($post) {
                // Update post title and description
                $post->post_title = $request->post_title;
                $post->description = $request->description;

                // random string generator
                $randomString = Str::random(20);

                // upload Video
                if ($request->has('post_video')) {
                    // Remove Old video
                    if (File::exists($post->post_video) && $post->post_thumbnail_image != 'uploads/post/video/video_placeholder.mp4') {
                        File::delete($post->post_video);
                    }
                    // Image store in local
                    $postVideo = Helper::fileUpload($request->file('post_video'), 'post/video', $request->post_video . '_' . $randomString);
                    $post->post_video = $postVideo;
                }

                // upload Image
                if ($request->has('post_thumbnail_image')) {
                    // Remove Old thumbnail image
                    if (File::exists($post->post_thumbnail_image) && $post->post_thumbnail_image != 'uploads/post/image/default_post_thumbnail_image.jpg') {
                        File::delete($post->post_thumbnail_image);
                    }
                    // Image store in local
                    $postImage = Helper::fileUpload($request->file('post_thumbnail_image'), 'post/image', $request->post_thumbnail_image . '_' . $randomString);
                    $post->post_thumbnail_image = $postImage;
                }
                $post->save();
                return redirect()->route('post.index')->with('t-success', 'Post Added Successfully');

                // Return success response
            }
        } catch (\Exception $e) {
            return redirect()->route('post.index')->with('t-error', $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        $post = AdminPost::findOrFail($id);
        // Remove Old video
        if ($post->post_video) {
            if (File::exists($post->post_video) && $post->post_video != 'uploads/post/video/video_placeholder.mp4') {
                File::delete($post->post_video);
            }
        }

        // Remove Old thumbnail image
        if ($post->post_thumbnail_image) {
            if (File::exists($post->post_thumbnail_image) && $post->post_thumbnail_image != 'uploads/post/image/default_post_thumbnail_image.jpg') {
                File::delete($post->post_thumbnail_image);
            }
        }
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item Deleted Successfully.',
        ]);
    }

    public function status($id)
    {
            $data = AdminPost::where('id', $id)->first();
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
