<?php

namespace App\Http\Controllers\Api\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\AdminAdvertisment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class AdminAdvertismentController extends Controller
{
    /**
     * Display a list of admin Advertisments.
     *
     * This function retrieves a paginated list of admin Advertisments from the database,
     * with each page containing a specified number of items. It also provides
     * metadata in the API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(){

        $advertisments = AdminAdvertisment::with('category')->orderBy('id', 'DESC')->get()->toArray();

        if ($advertisments) {
            return response()->json([
                'status' => true,
                'data' => $advertisments,
                'message' => 'Advertisments Fetched Sucessfully!',
                'code' => '200'
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Advertisment Not Found!',
                'code' => '404'
            ], 404);
        }
    }
    /**
     * Create a new admin advertisment.
     *
     * This function receives a request containing data for creating a new admin advertisment.
     * It validates the input data, uploads any provided advertisment image,
     * and then creates a new AdminAdvertisment instance in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request){
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer|exists:categories,id',
            'post_title' => 'required|string',
            'description' => 'string|nullable',
            'advertisment_image' => 'required|image|mimes:jpeg,png,jpg|max:1024',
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

        // upload Image
        if ($request->has('advertisment_image')) {
            // Image store in local
            $advertismentImage = Helper::fileUpload($request->file('advertisment_image'), 'advertisment', $request->advertisment_image . '_' . $randomString);
        }

        try {
        $adminAdvertisment = new AdminAdvertisment();
        $adminAdvertisment->user_id = Auth::guard('api')->user()->id;
        $adminAdvertisment->category_id = $request->category_id;
        $adminAdvertisment->post_title = $request->post_title;
        $adminAdvertisment->description = $request->description;
        $adminAdvertisment->advertisment_image = $advertismentImage ?? 'uploads/advertisment/default.jpg';
        $adminAdvertisment->save();

        return response()->json([
            'status'  => 'success',
            'message' =>  'Advertisment Created Successfull',
            'data'   => $adminAdvertisment,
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
     * Get details of a specific admin advertisment.
     *
     * This function retrieves details of a specific admin advertisment from the database
     * based on the provided advertisment ID.
     *
     * @param  int  $advertismentId The ID of the admin advertisment
     * @return \Illuminate\Http\JsonResponse
     */
    public function singleAdvertisment($advertismentId){

        // Get the Advertisment data
        $advertismentDetail = AdminAdvertisment::with('category')->where('id', $advertismentId)->first();

        if ($advertismentDetail) {
            return response()->json([
                'status' => true,
                'data' => $advertismentDetail,
                'message' => 'Advertisment detail Fetched Sucessfully!',
                'code' => '200'
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Advertisment not found!',
                'code' => '404'
            ], 404);
        }
    }

    /**
     * Update an existing admin advertisment.
     *
     * This function updates an existing admin advertisment in the database based on the provided data.
     * It validates the input data, uploads any provided video and thumbnail image, and then
     * updates the corresponding advertisment record in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request){
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'advertisment_id' => 'required|integer|exists:admin_advertisments,id',
            'category_id' => 'required|integer|exists:categories,id',
            'post_title' => 'required|string',
            'description' => 'string|nullable',
            'advertisment_image' => 'required|image|mimes:jpeg,png,jpg|max:1024',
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
        $advertisment = AdminAdvertisment::with('category')->where('id', $request->advertisment_id)->first();
        // dd($advertisment);
        if ($advertisment) {

            // Update post title and description
            $advertisment->category_id = $request->category_id;
            $advertisment->post_title = $request->post_title;
            $advertisment->description = $request->description;

            // random string generator
            $randomString = Str::random(20);


            // upload Image
            if ($request->has('advertisment_image')) {
                // Remove Old thumbnail image
                if (File::exists($advertisment->advertisment_image) && $advertisment->advertisment_image != 'uploads/advertisment/default.jpg') {
                    File::delete($advertisment->advertisment_image);
                }
                // Image store in local
                $advertismentImage = Helper::fileUpload($request->file('advertisment_image'), 'advertisment', $request->advertisment_image . '_' . $randomString);
                $advertisment->advertisment_image = $advertismentImage;
            }
            $advertisment->save();

            // Return success response
            return response()->json([
                'status'  => 'success',
                'message' =>  'Advertisment updated successfully',
                'data'   => $advertisment,
                'code' => '200'
            ], 200);
        } else {
            // Return error response if post not found
            return response()->json([
                'status'  => false,
                'message' => 'Advertisment not found',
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
     * Delete an admin advertisment.
     *
     * This function deletes an admin advertisment from the database based on the provided advertisment ID.
     * It also deletes any associated video and thumbnail image files from the storage.
     *
     * @param  int  $advertismentId The ID of the admin advertisment to be deleted
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($advertismentId){
        $advertisment = AdminAdvertisment::where('id', $advertismentId)->first();

        if ($advertisment) {
            // Remove Old Event image
            if ($advertisment->advertisment_image) {
                if (File::exists($advertisment->advertisment_image) && $advertisment->advertisment_image != 'uploads/advertisment/default.jpg') {
                    File::delete($advertisment->advertisment_image);
                }
            }

            $advertisment->delete();

            return response()->json([
                'status' => true,
                'message' => 'Advertisment successfully Deleted',
                'code' => '200'
            ], 200);
        } else {
            return response()->json([
                'status' => true,
                'message' => 'something went wrong.',
                'code' => '500'
            ], 500);
        }

    }
}
