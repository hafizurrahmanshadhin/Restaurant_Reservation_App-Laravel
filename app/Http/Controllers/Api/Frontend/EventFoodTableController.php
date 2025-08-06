<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\EventFood;
use App\Models\EventFoodImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Tymon\JWTAuth\Facades\JWTAuth;

class EventFoodTableController extends Controller
{
    /**
     * Display a paginated list of event Food.
     *
     * This function retrieves a paginated list of event food from the database,
     * with each page containing a specified number of items. It also provides
     * pagination metadata in the API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 10; // You can adjust this number as needed

        // Retrieve paginated Events
        $events = EventFood::where('user_id', Auth::guard('api')->user()->id)
        ->with('images')->latest()->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $events->currentPage(),
            'per_page' => $perPage,
            'total' => $events->total(),
            'last_page' => $events->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated events along with pagination data in the API response
        return response()->json([
            'events' => $events,
            'pagination' => $paginationData,
        ]);
    }


    /**
     * Create a new Event.
     *
     * This function receives a request containing data for creating a new Food event.
     * It validates the input data, uploads any provided multiple image,
     * and then creates a new Food event instance in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request){
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer|exists:categories,id',
            'event_id' => 'required|integer|exists:events,id',
            'food_title' => 'required|string',
            'event_description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:1024',
            'location_city' => 'required|string',
            'event_date' => 'required|date',
            'event_time' => 'required|date_format:H:i',
            'last_deadline_date' => 'date',
            'last_deadline_time' => 'required|date_format:H:i',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => 422,
            ], 422);
        }

        try {
        $eventFood = new EventFood();
        $eventFood->user_id = Auth::guard('api')->user()->id;
        $eventFood->category_id = $request->category_id;
        $eventFood->event_id = $request->event_id;
        $eventFood->food_title = $request->food_title;
        $eventFood->event_description = $request->event_description;
        $eventFood->location_city = $request->location_city;
        $eventFood->event_date = $request->event_date;
        $eventFood->event_time = $request->event_time;
        $eventFood->last_deadline_date = $request->last_deadline_date;
        $eventFood->last_deadline_time = $request->last_deadline_time;
        $eventFood->save();

        // Upload Image
        // random string generator
        $randomString = Str::random(20);
        // upload Image
        if ($request->has('image')) {
            // Image store in local
            $Image = Helper::fileUpload($request->file('image'), 'eventFoodImage', $request->image . '_' . $randomString);
        }

        $eventImage = new EventFoodImage();
        $eventImage->event_food_id = $eventFood->id;
        $eventImage->image = $Image ?? 'uploads/eventFoodImage/default.jpg';
        $eventImage->save();

        if ($eventFood && $eventImage) {
            return response()->json([
                'status'  => true,
                'message' =>  'Event Food Created Successfull',
                'data'   => $eventFood,
                'code'   => '200'
            ], 200);

        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'code'   => '500'
            ], 500);
        }
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
                'code'   => '500'
            ], 500);
        }
    }


    /**
     * Get details of a specific Event Food.
     *
     * This function retrieves details of a specific Event food from the database
     * based on the provided Event food ID.
     *
     * @param  int  $eventId The ID of the Event
     * @return \Illuminate\Http\JsonResponse
     */
    public function singleEventFood($eventFoodId){
        // Get the Event food data
        $eventFoodDetail = EventFood::where('user_id', Auth::guard('api')->user()->id)
        ->with('images')->where('id', $eventFoodId)->first();

        if ($eventFoodDetail) {
            return response()->json([
                'status' => true,
                'data' => $eventFoodDetail,
                'message' => 'Event food detail Fetched Sucessfully!',
                'code' => '200'
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Event Not Found!',
                'code' => '404'
            ], 404);
        }
    }

    /**
     * Update an existing Event food.
     *
     * This function updates an existing Event food in the database based on the provided data.
     * It validates the input data, and then
     * updates the corresponding event record in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */

    public function update(Request $request){
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'eventFood_id' => 'required|integer|exists:event_food,id',
            'category_id' => 'required|integer|exists:categories,id',
            'event_id' => 'required|integer|exists:events,id',
            'food_title' => 'required|string',
            'event_description' => 'required|string',
            'location_city' => 'required|string',
            'event_date' => 'required|date',
            'event_time' => 'required|date_format:H:i',
            'last_deadline_date' => 'date',
            'last_deadline_time' => 'required|date_format:H:i',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => 422,
            ], 422);
        }

        // Update data in database
        try {
        // Find The Event
        $eventFood = EventFood::where('user_id', Auth::guard('api')->user()->id)
        ->where('id', $request->eventFood_id)->first();

        if($eventFood){
            $eventFood->category_id = $request->category_id;
            $eventFood->event_id = $request->event_id;
            $eventFood->food_title = $request->food_title;
            $eventFood->event_description = $request->event_description;
            $eventFood->location_city = $request->location_city;
            $eventFood->event_date = $request->event_date;
            $eventFood->event_time = $request->event_time;
            $eventFood->last_deadline_date = $request->last_deadline_date;
            $eventFood->last_deadline_time = $request->last_deadline_time;
            $eventFood->save();

            if ($eventFood) {
                return response()->json([
                    'status'  => true,
                    'message' =>  'Event Food Updated Successfull',
                    'data'   => $eventFood,
                    'code'   => '200'
                ], 200);
            } else {
                return response()->json([
                    'status'  => false,
                    'message' => 'Something went wrong',
                    'code'   => '500'
                ], 500);
            }
        }else{
            // Return error response if event not found
            return response()->json([
                'status'  => false,
                'message' => 'Event food not found',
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
     * Delete an Event food.
     *
     * This function deletes an Event Food from the database based on the provided event Food ID.
     * It also deletes any associated thumbnail image files from the storage.
     *
     * @param  int  $event_id The ID of the Event to be deleted
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($eventFoodId){
        $eventFood = EventFood::where('user_id', Auth::guard('api')->user()->id)->with('images')->find($eventFoodId);

        if ($eventFood) {
            // delete images
            if (!empty($eventFood->images)) {
                foreach ($eventFood->images as $image) {
                    if (File::exists($image->image) && $image->image != 'uploads/eventFoodImage/default.jpg') {
                        File::delete($image->image);
                    }
                    $image->delete(); // Delete the image record from the database
                }
            }

            // delete data from Event Food table
            $eventFood->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Event food successfully deleted',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Event food not found.',
            ], 404);
        }
    }

    /**
     * Create a new Event Food Image.
     *
     * This function receives a request containing data for creating a new Food event Image.
     * It validates the  uploads any provided image,
     * and then creates a new Food event Image instance in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeImage(Request $request){
        // Validate the input data
        $validator = Validator::make($request->all(), [
            'event_food_id' => 'required|integer|exists:event_food,id',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
                'code' => 422,
            ], 422);
        }

        // Upload Image
        // random string generator
        $randomString = Str::random(20);
        // upload Image
        if ($request->has('image')) {
            // Image store in local
            $Image = Helper::fileUpload($request->file('image'), 'eventFoodImage', $request->image . '_' . $randomString);
        }
        try {
            $eventImage = new EventFoodImage();
            $eventImage->event_food_id = $request->event_food_id;
            $eventImage->image = $Image;
            $eventImage->save();

            if ($eventImage) {
                return response()->json([
                    'status'  => true,
                    'message' =>  'Event Image Uploaded Successfull',
                    'data'   => $eventImage,
                    'code'   => '200'
                ], 200);
            } else {
                return response()->json([
                    'status'  => false,
                    'message' => 'Something went wrong',
                    'code'   => '500'
                ], 500);
            }

        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
                'code'   => '500'
            ], 500);
        }
    }


    /**
     * Delete an Event food Image.
     *
     * This function deletes an Event Food image from the database based on the provided event Food ID.
     * It also deletes any associated image files from the storage.
     *
     * @param  int  $eFoodImgId The ID of the Event to be deleted
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteImage($eFoodImgId){
        $eventFoodImage = EventFoodImage::where('id', $eFoodImgId)->first();

        // Remove Old Event image
        if ($eventFoodImage) {
            if (File::exists($eventFoodImage->image)) {
                File::delete($eventFoodImage->image);
            }
            // delete from database
            $eventFoodImage->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Event Food Image successfully deleted',
                'code'   => '200'
            ], 200);

        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Event food not found.',
                'code'   => '404'
            ], 404);
        }
    }


    /**
     * Display a paginated list of event Foods It only Admin Can Watch.
     *
     * This function retrieves a paginated list of event Foods from the database,
     * with each page containing a specified number of items. It also provides
     * pagination metadata in the API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function adminIndex(Request $request)
    {
        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 10; // You can adjust this number as needed

        // Retrieve paginated Events
        $eventFoods = EventFood::with('images')->latest()->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $eventFoods->currentPage(),
            'per_page' => $perPage,
            'total' => $eventFoods->total(),
            'last_page' => $eventFoods->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated eventFoods along with pagination data in the API response
        return response()->json([
            'eventFoods' => $eventFoods,
            'pagination' => $paginationData,
        ]);
    }

    /**
     * Update an existing Event Food It only can change by Admin.
     *
     * This function updates an existing Event Food in the database based on the provided data.
     * It validates the status, event_rating then
     * updates the corresponding event record in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateInfo(Request $request)
    {
        // Validation the input data
        $validator = Validator::make($request->all(), [
            'status' => 'required|integer|in:0,1,2',
            'event_rating' => 'nullable|numeric|in:0,1,2,3,4,5',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors(),
                'code'    => '422',
            ], 422);
        }

        // Store data in database
        try {
            // Find The Event
            $eventFoods = EventFood::where('id', $request->event_id)->first();


            if ($eventFoods) {
                $eventFoods->status = $request->status;
                $eventFoods->event_rating = $request->event_rating;
                $eventFoods->save();

                // Return success response
                return response()->json([
                    'status'  => true,
                    'message' =>  'Event Status updated successfully',
                    'data'   => $eventFoods,
                    'code' => '200'
                ], 200);
            } else {
                // Return error response if Event not found
                return response()->json([
                    'status'  => true,
                    'message' => 'Event not found',
                    'data'   => $eventFoods,
                    'code' => '200'
                ],200);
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


}
