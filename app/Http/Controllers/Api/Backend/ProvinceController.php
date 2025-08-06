<?php

namespace App\Http\Controllers\Api\Backend;

use App\Http\Controllers\Controller;
use App\Models\Province;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProvinceController extends Controller
{
    /**
     * Display a paginated list of province.
     *
     * This function retrieves a paginated list of province from the database,
     * with each page containing a specified number of items. It also provides
     * pagination metadata in the API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $provinces = Province::all();

        // Return paginated province along with pagination data in the API response
        return response()->json([
            'status' => true,
            'data' => $provinces,
            'code' => '200',
        ], 200);
    }

    /**
     * Create a new province.
     *
     * This function receives a request containing data for creating a new province.
     * It validates the input data, uploads any provided thumbnail image,
     * and then creates a new province instance in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:200|unique:provinces,name',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => "422",
            ], 422);
        }

        try {
            $province = new Province();
            $province->name = $request->name;
            $province->save();

            return response()->json([
                'status' => true,
                'message' => 'Province Created Successfull',
                'data' => $province,
                'code' => '200',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'code' => '500',
            ], 500);
        }
    }

    /**
     * Get details of a specific province.
     *
     * This function retrieves details of a specific province from the database
     * based on the provided province ID.
     *
     * @param  int  $provinceId The ID of the province
     * @return \Illuminate\Http\JsonResponse
     */
    public function singleProvince($id)
    {
        // Get the province data
        $provinceDetail = Province::where('id', $id)->first();

        if ($provinceDetail) {
            return response()->json([
                'status' => true,
                'data' => $provinceDetail,
                'message' => 'province detail Fetched Sucessfully!',
                'code' => '200',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'province Not Found!',
                'code' => '404',
            ], 404);
        }
    }

    /**
     * Update an existing province.
     *
     * This function updates an existing province in the database based on the provided data.
     * It validates the input data, uploads thumbnail image, and then
     * updates the corresponding province record in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'name' => 'required|string',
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
            // Find The province
            $province = Province::where('id', $request->id)->first();

            if ($province) {
                // Update province  and province Image
                $province->name = $request->name;
                $province->save();
                // Return success response
                return response()->json([
                    'status' => true,
                    'message' => 'Province updated successfully',
                    'data' => $province,
                    'code' => '200',
                ], 200);
            } else {
                // Return error response if province not found
                return response()->json([
                    'status' => false,
                    'message' => 'Province not found',
                    'code' => '404',
                ], 404);
            }
        } catch (Exception $e) {
            // Return error response if an exception occurs
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'code' => '500',
            ], 500);
        }
    }

    /**
     * Delete an province.
     *
     * This function deletes an province from the database based on the provided province ID.
     * It also deletes any associated thumbnail image files from the storage.
     *
     * @param  int  $province_id The ID of the province to be deleted
     * @return \Illuminate\Http\JsonResponse
     */
    public function status($id)
    {
        $province = Province::where('id', $id)->first();

        if (!$province) {
            return response()->json([
                'status' => false,
                'message' => 'Province Not Found',
                'code' => '404',
            ], 404);
        }

        $newStatus = ($province->status == 0) ? "1" : "0";

        $province->status = $newStatus;
        $province->save();

        return response()->json([
            'status' => true,
            'message' => ($newStatus == 1) ? 'Province Published Successfully' : 'Province Unpublished Successfully',
            'data' => $province,
            'code' => '200',
        ], 200);
    }

    /**
     * Status Cnagger an province.
     *
     * This function deletes an province from the database based on the provided province ID.
     * It also deletes any associated thumbnail image files from the storage.
     *
     * @param  int  $province_id The ID of the province to be deleted
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($id)
    {
        $province = Province::where('id', $id)->first();

        try {
            $province->delete();
            return response()->json([
                'status' => true,
                'message' => 'Province successfully Deleted',
                'code' => '200',
            ], 200);
        } catch (Exception $e) {
            // Return error response if an exception occurs
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'code' => '500',
            ], 500);
        }
    }
}
