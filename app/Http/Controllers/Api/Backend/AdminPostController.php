<?php

namespace App\Http\Controllers\Api\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\AdminPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class AdminPostController extends Controller
{
    /**
     * Display a paginated list of admin posts.
     *
     * This function retrieves a paginated list of admin posts from the database,
     * with each page containing a specified number of items. It also provides
     * pagination metadata in the API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request){

        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 1; // You can adjust this number as needed

        // Retrieve paginated AdminPosts
        $adminPosts = AdminPost::latest()->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $adminPosts->currentPage(),
            'per_page' => $perPage,
            'total' => $adminPosts->total(),
            'last_page' => $adminPosts->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated admin posts along with pagination data in the API response
        return response()->json([
            'admin_posts' => $adminPosts,
            'pagination' => $paginationData,
        ]);
    }

    /**
     * Create a new admin post.
     *
     * This function receives a request containing data for creating a new admin post.
     * It validates the input data, uploads any provided video and thumbnail image,
     * and then creates a new AdminPost instance in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storePost(Request $request){

        // Validate the input data
        $validator = Validator::make($request->all(), [
            'post_title' => 'required|string',
            'description' => 'string|nullable',
            'post_video' => 'nullable|file|mimetypes:video/mp4,video/mpeg,video/quicktime|max:102400',
            'post_thumbnail_image' => 'required|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => 422,
            ], 422);
        }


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
            $adminPost->user_id = Auth::guard('api')->user()->id;
            $adminPost->post_title = $request->post_title;
            $adminPost->description = $request->description;
            $adminPost->post_video = $postVideo ?? 'uploads/post/video/video_placeholder.mp4';
            $adminPost->post_thumbnail_image = $postImage ?? 'uploads/post/image/default_post_thumbnail_image.jpg';
            $adminPost->save();

            return response()->json([
                'status'  => 'success',
                'message' =>  'Post Created Successfull',
                'data'   => $adminPost,
                'code'   => '200'
            ], 200);



        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'code'   => '500'
            ], 500);
        }
    }

    /**
     * Get details of a specific admin post.
     *
     * This function retrieves details of a specific admin post from the database
     * based on the provided post ID.
     *
     * @param  int  $postId The ID of the admin post
     * @return \Illuminate\Http\JsonResponse
     */
    public function singlePost($postId)
    {
        // Get the post data
        $postDetail = AdminPost::where('id',$postId)->first();

        if($postDetail){
            return response()->json([
                'status' => true,
                'data' => $postDetail,
                'message' => 'Post detail Fetched Sucessfully!',
                'code'=>'200'
            ], 200);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'Post not found!',
                'code'=> '404'
            ], 404);
        }
    }


    /**
     * Update an existing admin post.
     *
     * This function updates an existing admin post in the database based on the provided data.
     * It validates the input data, uploads any provided video and thumbnail image, and then
     * updates the corresponding post record in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePost(Request $request){
        // Validation
        $validator = Validator::make($request->all(), [
            'post_id' => 'required|integer',
            'post_title' => 'required|string',
            'description' => 'string|nullable',
            'post_video' => 'nullable|file|mimetypes:video/mp4,video/mpeg,video/quicktime|max:1024',
            'post_thumbnail_image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => 422,
            ], 422);
        }

        // Store data in database
        try {
            // Find The Post
            $post = AdminPost::where('id', $request->post_id)->first();

            if($post){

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

                // Return success response
                return response()->json([
                    'status'  => 'success',
                    'message' =>  'Post updated successfully',
                    'data'   => $post,
                    'code' => '200'
                ], 200);
            }else{
                // Return error response if post not found
                return response()->json([
                    'status'  => false,
                    'message' => 'Post not found',
                    'code' => '404'
                ], 404);
            }
        } catch (Exception $e) {
            // Return error response if an exception occurs
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'code' => '500'
            ], 500);
        }
    }

    /**
     * Delete an admin post.
     *
     * This function deletes an admin post from the database based on the provided post ID.
     * It also deletes any associated video and thumbnail image files from the storage.
     *
     * @param  int  $postId The ID of the admin post to be deleted
     * @return \Illuminate\Http\JsonResponse
     */
    public function deletePost($postId)
    {
        $post = AdminPost::where('id', $postId)->first();

        try {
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
            'status' => true,
            'message' => 'Post successfully Deleted',
            'code' => '200'
        ], 200);
        } catch (Exception $e) {
            // Return error response if an exception occurs
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'code' => '500'
            ], 500);
        }
    }

}
