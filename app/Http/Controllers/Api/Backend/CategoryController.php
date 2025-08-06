<?php

namespace App\Http\Controllers\Api\Backend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    /**
     * Display a paginated list of categories.
     *
     * This function retrieves a paginated list of categories from the database,
     * with each page containing a specified number of items. It also provides
     * pagination metadata in the API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('id', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $categories,
            'code' => "200"
        ], 200);
    }

    /**
     * Create a new category.
     *
     * This function receives a request containing data for creating a new category.
     * It validates the input data, uploads any provided thumbnail image,
     * and then creates a new category instance in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request){
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'categories' => 'required|string',
            'categories_thumbnail' => 'image|mimes:jpeg,png,jpg|max:1024',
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
        if ($request->has('categories_thumbnail')) {
            // Image store in local
            $categoryImage = Helper::fileUpload($request->file('categories_thumbnail'), 'category', $request->categories_thumbnail . '_' . $randomString);
        }

        try {
        $category = new Category();
        $category->categories = $request->categories;
        $category->categories_thumbnail = $categoryImage ?? 'uploads/category/default_categories_thumbnail.jpg';
        $category->save();

        return response()->json([
            'status'  => true,
            'message' =>  'category Created Successfull',
            'data'   => $category,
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
     * Get details of a specific Category.
     *
     * This function retrieves details of a specific Category from the database
     * based on the provided Category ID.
     *
     * @param  int  $categoryId The ID of the Category
     * @return \Illuminate\Http\JsonResponse
     */
    public function singleCategory($categoryId){
        // Get the Category data
        $categoryDetail = Category::where('id', $categoryId)->first();

        if ($categoryDetail) {
            return response()->json([
                'status' => true,
                'data' => $categoryDetail,
                'message' => 'category detail Fetched Sucessfully!',
                'code' => '200'
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Category Not Found!',
                'code' => '404'
            ], 404);
        }
    }

    /**
     * Update an existing Category.
     *
     * This function updates an existing Category in the database based on the provided data.
     * It validates the input data, uploads thumbnail image, and then
     * updates the corresponding category record in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request){
        // Validation
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer',
            'categories' => 'required|string',
            'categories_thumbnail' => 'image|mimes:jpeg,png,jpg|max:1024',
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
        // Find The Category
        $category = Category::where('id', $request->category_id)->first();
        // dd($category);

        if($category){
            // Update categories  and category Image
            $category->categories = $request->categories;

            // random string generator
            $randomString = Str::random(20);

            // upload Image
            if ($request->has('categories_thumbnail')) {
                // Remove Old thumbnail image
                if (File::exists($category->categories_thumbnail) && $category->categories_thumbnail != 'uploads/category/default_categories_thumbnail.jpg'
                ) {
                    File::delete($category->categories_thumbnail);
                }
                // Image store in local
                $categoryImage = Helper::fileUpload($request->file('categories_thumbnail'), 'category', $request->categories_thumbnail . '_' . $randomString);
                $category->categories_thumbnail = $categoryImage;
            }
            $category->save();
            // Return success response
            return response()->json([
                'status'  => true,
                'message' =>  'Category updated successfully',
                'data'   => $category,
                'code' => '200'
            ], 200);
        } else {
            // Return error response if category not found
            return response()->json([
                'status'  => false,
                'message' => 'category not found',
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
     * Delete an Category.
     *
     * This function deletes an Category from the database based on the provided category ID.
     * It also deletes any associated thumbnail image files from the storage.
     *
     * @param  int  $category_id The ID of the Category to be deleted
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($categoryId){
        $category = Category::where('id', $categoryId)->first();

        try {
        // Remove Old thumbnail image
        if ($category->categories_thumbnail) {
            if (File::exists($category->categories_thumbnail) && $category->categories_thumbnail != 'uploads/category/default_categories_thumbnail.jpg') {
                File::delete($category->categories_thumbnail);
            }
        }

        $category->delete();

        return response()->json([
            'status' => true,
            'message' => 'Category successfully Deleted',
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
