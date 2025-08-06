<?php

namespace App\Http\Controllers\Api\Frontend;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\AdminAdvertisment;
use App\Models\AdminPost;
use App\Models\Category;
use App\Models\Event;
use App\Models\EventBooking;
use App\Models\EventFood;
use App\Models\Province;
use App\Models\User;
use App\Models\UserRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller {

    /**
     * Display a list of Admin Post.
     *
     * This function retrieves a list of Admin Post from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function adminPosts() {
        // Get the Event food data
        $posts = AdminPost::where('status', '1')->orderBy('id', 'DESC')->limit(8)->get()->toArray();

        if ($posts) {
            return response()->json([
                'status'  => true,
                'data'    => $posts,
                'message' => 'Posts Fetched Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Post Not Found!',
                'code'    => '404',
            ], 404);
        }
    }

    /**
     * Display a list of All Admin posts.
     *
     * This function retrieves a list of All Admin posts from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function allPosts(Request $request) {
        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 20; // You can adjust this number as needed

        // Retrieve paginated Events
        $posts = AdminPost::where('status', '1')->latest()->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $posts->currentPage(),
            'per_page'     => $perPage,
            'total'        => $posts->total(),
            'last_page'    => $posts->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated posts along with pagination data in the API response
        return response()->json([
            'posts'      => $posts,
            'pagination' => $paginationData,
        ]);
    }

    /**
     * Get details of a specific Post.
     *
     * This function retrieves details of a specific Post from the database
     * based on the provided Admin Post ID.
     *
     * @param  int  $adminPostId The ID of the Event
     * @return \Illuminate\Http\JsonResponse
     */
    public function singlePost($adminPostId) {
        // Get the admin Post Details data
        $post = AdminPost::where('status', '1')->where('id', $adminPostId)->first();

        if ($post) {
            return response()->json([
                'status'  => true,
                'data'    => $post,
                'message' => 'Post detail Fetched Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Post Not Found!',
                'code'    => '404',
            ], 404);
        }
    }

    /**
     * Display a list of Upcoming Events.
     *
     * This function retrieves a list of Upcoming Events from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function upcomingEvents() {
        // Get the upcoming Event data at home page
        $events = Event::with('user.userDetail')->where('status', '1')
            ->where('event_date', '>=', now()) // Include only upcoming events
            ->orderBy('event_date', 'asc')
            ->limit(4)
            ->get()
            ->toArray();

        if ($events) {
            return response()->json([
                'status'  => true,
                'data'    => $events,
                'message' => 'Events Fetched Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Event Not Found!',
                'code'    => '404',
            ], 404);
        }
    }

    /**
     * Display a list of All Events.
     *
     * This function retrieves a list of All Events from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function allEvents(Request $request) {

        $validation = Validator::make($request->all(), [
            'category' => 'nullable|numeric|exists:categories,id',
            'province' => 'nullable|numeric|exists:provinces,id',
            'date'     => 'nullable|date_format:Y-m-d',
            'title'    => 'nullable|string',
        ]);

        if ($validation->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validation->errors(),
                'code'    => '422',
            ], 422);
        }

        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 20; // You can adjust this number as needed

        // Retrieve paginated Events
        $events = Event::with('user.UserDetail')->whereDate('event_date', '>=', now())->orderBy('event_date', 'asc');

        if ($request->has('category')) {
            $events = $events->where('category_id', $request->input('category'));
        }
        if ($request->has('province')) {
            $events = $events->where('province_id', $request->input('province'));
        }
        if ($request->has('date')) {
            $events = $events->whereDate('event_date', $request->input('date'));
        }
        if ($request->has('title')) {
            $events = $events->where('event_name', 'like', '%' . $request->input('title') . '%');
        }

        $events = $events->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $events->currentPage(),
            'per_page'     => $perPage,
            'total'        => $events->total(),
            'last_page'    => $events->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated events along with pagination data in the API response
        return response()->json([
            'events'     => $events,
            'pagination' => $paginationData,
        ]);
    }
    /**
     * Display a list of All Pending Events.
     *
     * This function retrieves a list of All Events from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function pendingEvents(Request $request) {

        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 20; // You can adjust this number as needed

        // Retrieve paginated Events
        $events = Event::with('user.UserDetail')->where('status', '0')
            ->orderBy('event_date', 'asc')->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $events->currentPage(),
            'per_page'     => $perPage,
            'total'        => $events->total(),
            'last_page'    => $events->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated events along with pagination data in the API response
        return response()->json([
            'events'     => $events,
            'pagination' => $paginationData,
        ]);
    }

    /**
     * Get details of a Event Post.
     *
     * This function retrieves details of a specific Event Post from the database
     * based on the provided Event ID.
     *
     * @param  int  $eventId The ID of the Event
     * @return \Illuminate\Http\JsonResponse
     */
    public function singleEvent($eventId) {
        // Get the Event Details data
        $event = Event::where('id', $eventId)->with('booking')->first();

        if ($event) {
            return response()->json([
                'status'  => true,
                'data'    => $event,
                'message' => 'Event Detail Fetched Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Event Not Found!',
                'code'    => '404',
            ], 404);
        }
    }
    /**
     * Get All Event Participants.
     *
     * This function retrieves details of a specific Event Post from the database
     * based on the provided Event ID.
     *
     * @param  int  $eventId The ID of the Event
     * @return \Illuminate\Http\JsonResponse
     */
    public function eventParticipants($eventId) {
        // Get the Event Details data
        $eventParticipants = EventBooking::where('event_id', $eventId)->with('user')->get();
        $pending           = $eventParticipants->where('booking_status', 0)->toArray();
        $approved          = $eventParticipants->where('booking_status', 1)->toArray();
        $rejected          = $eventParticipants->where('booking_status', 2)->toArray();

        $data = [
            'pending'  => array_values($pending),
            'approved' => array_values($approved),
            'rejected' => array_values($rejected),
        ];

        if (!empty($pending) || !empty($approved) || !empty($rejected)) {
            return response()->json([
                'status'  => true,
                'data'    => $data,
                'message' => 'Get Participants Successfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Participants Not Found!',
                'code'    => '404',
            ], 404);
        }
    }

    /**
     * Display a list of Category Related data.
     *
     * This function retrieves a list of Category and It Related data  from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function categoryData() {
        $categoriesData = Category::where('status', '1')->with([
            'events' => function ($query) {
                $query->where('status', '1')
                    ->whereDate('event_date', '>=', now());
            },
        ], 'user')
            ->get()
            ->map(function ($category) {
                return [
                    'category_name' => $category['categories'],
                    'category_id'   => $category['id'],
                    'events'        => $category['events'],
                ];
            })
            ->toArray();

        if ($categoriesData) {
            return response()->json([
                'status'  => true,
                'data'    => $categoriesData,
                'message' => 'Category Data Fetched Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Data Not Found!',
                'code'    => '404',
            ], 404);
        }
    }

    public function SingleCategoryData(Request $request, $categoryId) {
        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 20; // You can adjust this number as needed

        // Start with a base query for upcoming events with status '1'
        $events = Event::whereDate('event_date', '>=', now())->orderBy('event_date', 'asc'); // Include only upcoming events

        // Check and apply filters
        if ($categoryId != 'all') {
            $events->where('category_id', $categoryId);
        }

        if ($request->has('province')) {
            $events->whereHas('province', function ($query) use ($request) {
                $query->where('id', $request->input('province'));
            });
        }

        if ($request->has('date')) {
            $events->whereDate('event_date', $request->input('date'));
        }

        if ($request->has('title')) {
            $events->where('event_name', 'like', '%' . $request->input('title') . '%');
        }

        // Retrieve paginated Events
        $events = $events->with('province', 'category')->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $events->currentPage(),
            'per_page'     => $perPage,
            'total'        => $events->total(),
            'last_page'    => $events->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated events along with pagination data in the API response
        return response()->json([
            'events'     => $events,
            'pagination' => $paginationData,
        ]);
    }

    /**
     * Display a list of All category.
     *
     * This function retrieves a list of All category from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function category() {
        $categories = Category::where('status', '1')->get()->toArray();

        if ($categories) {
            return response()->json([
                'status'  => true,
                'data'    => $categories,
                'message' => 'Category Fetched Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Category Not Found!',
                'code'    => '404',
            ], 404);
        }
    }

    /**
     * Display a list of All Event food.
     *
     * This function retrieves a list of All Event food from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function foods() {
        $foods = EventFood::where('status', '1')
            ->where('event_date', '>=', now())
            ->with('images')->orderBy('id', 'DESC')->limit(8)->get()->toArray();

        return response()->json([
            'status'  => true,
            'data'    => $foods,
            'message' => 'Foods Fetched Sucessfully!',
            'code'    => '200',
        ], 200);
    }

    /**
     * Get details of a Event Food.
     *
     * This function retrieves details of a specific Event Food from the database
     * based on the provided Event Food ID.
     *
     * @param  int  $eventId The ID of the Event
     * @return \Illuminate\Http\JsonResponse
     */
    public function singleFood($foodId) {
        // Get the Event Food Details data
        $eventFood = EventFood::where('status', '1')
            ->where('event_date', '>=', now())
            ->with('images')->where('id', $foodId)->first();

        if ($eventFood) {
            return response()->json([
                'status'  => true,
                'data'    => $eventFood,
                'message' => 'Event Food Detail Fetched Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Event Food Not Found!',
                'code'    => '404',
            ], 404);
        }
    }

    /**
     * Display a list of All Event Foods.
     *
     * This function retrieves a list of All Event Foods from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function allFoods(Request $request) {
        // Get the page number from the request query parameters, or default to 1 if not provided
        $page = $request->query('page', 1);

        // Set the number of items per page
        $perPage = 20; // You can adjust this number as needed

        // Retrieve paginated Events
        $eventFood = EventFood::where('status', '1')
            ->where('event_date', '>=', now())
            ->with('images')->latest()->paginate($perPage);

        // You can also customize the pagination response if needed
        $paginationData = [
            'current_page' => $eventFood->currentPage(),
            'per_page'     => $perPage,
            'total'        => $eventFood->total(),
            'last_page'    => $eventFood->lastPage(),
            // Add more pagination data as needed
        ];

        // Return paginated eventFood along with pagination data in the API response
        return response()->json([
            'eventFood'  => $eventFood,
            'pagination' => $paginationData,
        ]);
    }

    /**
     * Display a list of Admin Advertisment.
     *
     * This function retrieves a list of Admin Advertisment from the database,
     * with each page containing a specified number of items. It also provides
     * metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function adminAdvertisments() {
        $advertisments = AdminAdvertisment::with('category')->where('status', '1')
            ->orderBy('id', 'DESC')->limit(8)->get()->toArray();

        if ($advertisments) {
            return response()->json([
                'status'  => true,
                'data'    => $advertisments,
                'message' => 'Advertisment Fetched Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Advertisment Not Found!',
                'code'    => '404',
            ], 404);
        }
    }

    /**
     * Get details of a specific Advertisment.
     *
     * This function retrieves details of a specific Advertisment from the database
     * based on the provided Admin Advertisment ID.
     *
     * @param  int  $adminAdvertismentId The ID of the Event
     * @return \Illuminate\Http\JsonResponse
     */
    public function singleAdvertisments($adminAdvertismentId) {
        // Get the admin Post Details data
        $advertisment = AdminAdvertisment::with('category')->where('status', '1')->where('id', $adminAdvertismentId)->first();

        if ($advertisment) {
            return response()->json([
                'status'  => true,
                'data'    => $advertisment,
                'message' => 'Advertisment detail Fetched Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Advertisment Not Found!',
                'code'    => '404',
            ], 404);
        }
    }
    /**
     * Display a list of All Event food.
     *
     * This function retrieves a list of All Event food from the database,
     * with each page containing a specified number of items. It also provides
     *  metadata in the API response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function provinces() {
        $province = Province::where('status', '1')->orderBy('id', 'DESC')->get();
        return response()->json([
            'status'  => true,
            'data'    => $province,
            'message' => 'Province Fetched Sucessfully!',
            'code'    => '200',
        ], 200);
    }

    /**
     * Owner Rating User
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function ownerRatingUser(Request $request) {
        //  return 10;
        $validation = Validator::make($request->all(), [
            'user_id'          => 'required|exists:users,id',
            'rating'           => 'required|numeric|in:0,1,2,3,4,5',
            'event_booking_id' => 'required|numeric|exists:event_bookings,id',
        ]);
        if ($validation->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validation->errors()->first(),
                'code'    => '400',
            ], 400);
        }

        $user    = User::find($request->user_id);
        $booking = EventBooking::where('id', $request->event_booking_id)->where('user_id', $request->user_id)->first();

        if ($user && $booking) {

            $userRating = UserRating::where('user_id', $request->user_id)
                ->where('event_booking_id', $request->event_booking_id)
                ->where('owner_id', auth()->user()->id)
                ->first();

            if (!empty($userRating)) {
                $userRating->rating = $request->rating;
                $userRating->save();
            } else {
                $userRating                   = new UserRating();
                $userRating->user_id          = $request->user_id;
                $userRating->owner_id         = auth()->user()->id;
                $userRating->event_booking_id = $request->event_booking_id;
                $userRating->rating           = $request->rating;
                $userRating->save();
            }
            $__userRating       = Helper::GetRating('user', $request->user_id);
            $__dec              = number_format($__userRating, 1);
            $user->user_rateing = $__dec;
            $user->save();

            return response()->json([
                'status'  => true,
                'data'    => $user,
                'message' => 'Rating Sucessfully!',
                'code'    => '200',
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid data!',
                'code'    => '404',
            ], 404);
        }
    }

    /**
     * Owner Rating User
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserRating(Request $request) {
        // Validate the request
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'event_booking_id' => 'required|numeric|exists:event_bookings,id',
        ]);

        // Fetch the rating matching user_id and owner_id
        $getRating = UserRating::where('user_id', $request->user_id)
            ->where('event_booking_id', $request->event_booking_id)
            ->pluck('rating');

        // Check if the rating exists and return appropriate response
        if ($getRating->isNotEmpty()) {
            return response()->json([
                'status'  => true,
                'rating'  => $getRating[0],
                'message' => 'Owner rating fetched',
                'code'    => "200",
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'rating'  => "0",
                'message' => 'Owner rating not found',
                'code'    => "404",
            ], 404);
        }
    }
}
