<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Middleware\TokenVerificationMiddleware;
use App\Http\Controllers\Api\Backend\AdminController;
use App\Http\Controllers\Api\Frontend\HomeController;
use App\Http\Controllers\Api\Frontend\UserController;
use App\Http\Controllers\Api\Frontend\EventController;
use App\Http\Controllers\Api\Backend\CategoryController;
use App\Http\Controllers\Api\Backend\ProvinceController;
use App\Http\Controllers\Api\Backend\AdminPostController;
use App\Http\Controllers\Api\Frontend\EventBookingController;
use App\Http\Controllers\Api\Frontend\EventFoodTableController;
use App\Http\Controllers\Api\Backend\AdminAdvertismentController;
use App\Http\Controllers\Api\Backend\BlockController;
use App\Http\Controllers\Api\Backend\ReportController;
use App\Http\Controllers\Api\Frontend\OwnerEventBookingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post("register", [AuthController::class, "register"]);
Route::post("login", [AuthController::class, "login"]);
Route::post("account-verify", [AuthController::class, "accountVerify"]);
Route::post("resend-otp", [AuthController::class, "resendOTP"]);
Route::post("forgot-password", [AuthController::class, "forgotPassword"]);
Route::post("reset-password", [AuthController::class, "resetPassword"]);


// Admin Route
Route::group([
    "middleware" => ["auth:api"]
], function(){

    Route::get('/get-user-data',[AuthController::class,'user_data']);
    Route::post('/get-user-singledata',[AuthController::class,'user_singledata']);
    Route::post('/user-info',[AuthController::class,'userInformation']);
    // Logout
    Route::post("logout",[AuthController::class,"logoutUser"]);
    // refresh token
    Route::get("refresh", [AuthController::class, "refreshToken"]);

    // Update User
    Route::post("user/update", [AuthController::class, "updateUser"]);
    // Update Password
    Route::post("user/update/password", [AuthController::class, "updatePassword"]);

    // Admin route
    Route::prefix('admin')->middleware('admin')->group(function () {
        // Post Module
        Route::post('/post-create', [AdminPostController::class, 'storePost']);
        Route::get('/post', [AdminPostController::class, 'index']);
        Route::get('/post-detail/{postId}', [AdminPostController::class, 'singlePost']);
        Route::post('/post-update', [AdminPostController::class, 'updatePost']);
        Route::delete('/post-delete/{postId}', [AdminPostController::class, 'deletePost']);

        // Advertisment Module
        Route::get('/advertisment', [AdminAdvertismentController::class, 'index']);
        Route::post('/advertisment-create', [AdminAdvertismentController::class, 'store']);
        Route::get('/advertisment-detail/{advertismentId}', [AdminAdvertismentController::class, 'singleAdvertisment']);
        Route::post('/advertisment-update', [AdminAdvertismentController::class, 'update']);
        Route::delete('/advertisment-delete/{advertismentId}', [AdminAdvertismentController::class, 'delete']);

        // category Module
        Route::get('/category', [CategoryController::class, 'index']);
        Route::post('/category-create', [CategoryController::class, 'store']);
        Route::get('/category-detail/{categoryId}', [CategoryController::class, 'singleCategory']);
        Route::post('/category-update', [CategoryController::class, 'update']);
        Route::delete('/category-delete/{categoryId}', [CategoryController::class, 'delete']);

        // Event Module Update status, event_rating, admin_report
        Route::post('/event-info', [EventController::class, 'updateInfo']);
        Route::get('/event', [EventController::class, 'adminIndex']);
        Route::get('/event/pending', [EventController::class, 'eventPending']);

        // Event food Module Update status, event_rating
        Route::post('/event-food-info', [EventFoodTableController::class, 'updateInfo']);
        Route::get('/event-food', [EventFoodTableController::class, 'adminIndex']);



        // province Module
        Route::get('/provinces', [ProvinceController::class, 'index']);
        Route::post('/province/create', [ProvinceController::class, 'store']);
        Route::get('/province/detail/{id}', [ProvinceController::class, 'singleProvince']);
        Route::post('/province/update', [ProvinceController::class, 'update']);
        Route::delete('/province/delete/{id}', [ProvinceController::class, 'delete']);
        Route::get('/province/status/{id}', [ProvinceController::class, 'status']);



        // Members(User List)
        Route::get('/members', [AdminController::class,'members']);
        // Get Only Owner
        Route::get('/owners', [AdminController::class,'getAllOwner']);
        // Get Only Users
        Route::get('/get-users', [AdminController::class,'getAllUser']);

    });
});

Route::group([
        "middleware" => ["auth:api"]
],function () {
    // Owner route
    Route::prefix('owner')->middleware('owner')->group(function () {
        // Event Module
        Route::get('/event', [EventController::class, 'index']);
        Route::post('/event-create', [EventController::class, 'store']);
        Route::post('/event-shared-links', [EventController::class, 'eventSharedLinks']);
        Route::get('/event-detail/{eventId}', [EventController::class, 'singleEvent']);
        Route::post('/event-update', [EventController::class, 'update']);
        Route::delete('/event-delete/{eventId}', [EventController::class, 'delete']);


        //Up Comming Event List
        Route::get('/event/upcoming', [EventController::class, 'upcomingEvents']);
        Route::get('/event/past', [EventController::class, 'passedEvents']);
        Route::get('/event/my-event', [EventController::class, 'MyEvents']);
        Route::get('/event/my-pending-event', [EventController::class, 'pendingEvents']);

        // Event Food Table Module
        Route::get('/event-food', [EventFoodTableController::class, 'index']);
        Route::post('/event-food-create', [EventFoodTableController::class, 'store']);
        Route::get('/event-food-detail/{eventFoodId}', [EventFoodTableController::class, 'singleEventFood']);
        Route::post('/event-food-update', [EventFoodTableController::class, 'update']);
        Route::delete('/event-food-delete/{eventFoodId}', [EventFoodTableController::class, 'delete']);
        // Event Food Image Module
        Route::post('/event-food/image-create', [EventFoodTableController::class, 'storeImage']);
        Route::delete('/event-food/image-delete/{eFoodImgId}', [EventFoodTableController::class, 'deleteImage']);

        // Owner Event Booking upcoming,past Module
        Route::get('/event-booking/upcoming', [OwnerEventBookingController::class, 'upcomingRecords']);
        Route::post('/event-booking/confirmation', [OwnerEventBookingController::class, 'bookingConfirmation']);
        Route::get('/event-booking/past', [OwnerEventBookingController::class, 'pastRecords']);
        // Event Booking Get Participants Module
        Route::get('/event-booking/participants/{eventId}', [OwnerEventBookingController::class, 'eventParticipants']);
        // Approve or rejected by owner
        Route::post('/event-booking/participants-status', [OwnerEventBookingController::class, 'bookingStatus']);


        // Owner rating User
        Route::post('/rating-user', [HomeController::class, 'ownerRatingUser']);
        Route::post('/get-user-rating', [HomeController::class, 'getUserRating']);

        Route::post('/report/store', [ReportController::class, 'store']);
        Route::get('/report/get', [ReportController::class, 'index']);

        Route::post('/block/store', [BlockController::class, 'store']);

    });

});



Route::group([
    "middleware" => ["auth:api"]
], function () {
    // User route
    Route::prefix('user')->middleware('user')->group(function () {
        // Event Booking Module
        Route::post('/event-booking-create', [EventBookingController::class, 'store']);
        // Event Task Assign into Booking
        Route::post('/event-booking-task-create', [EventBookingController::class, 'taskLink']);
        // Event Booking upcoming,past Module
        Route::get('/event-booking/upcoming', [EventBookingController::class, 'upcomingRecords']);
        Route::get('/event-booking/past', [EventBookingController::class, 'pastRecords']);
        // Single Event Booking Module
        Route::get('/event-booking-detail/{eventBookingId}', [EventBookingController::class, 'singleEventBooking']);
        // Cancel Event Booking Module
        Route::post('/event-booking-cancel', [EventBookingController::class, 'cancelBooking']);


        // Booking list of without review and without task
        Route::get('/review-pending-list', [EventBookingController::class, 'ReviewPendingList']);



        // Rating on Event
        Route::post('/rating-event',[EventController::class,'eventRating']);

    });
});


Route::group([
    "middleware" => ["auth:api"]
],
    function () {
        // show Admin Post
        Route::get('/admin-post', [HomeController::class, 'adminPosts']);
        Route::get('/all-post', [HomeController::class, 'allPosts']);
        Route::get('/admin-post/{adminPostId}', [HomeController::class, 'singlePost']);

        // show Admin Advertisment
        Route::get('/admin-advertisment', [HomeController::class, 'adminAdvertisments']);
        Route::get('/admin-advertisment/{adminAdvertismentId}', [HomeController::class, 'singleAdvertisments']);

        // Show Events
        Route::get('/upcoming-events', [HomeController::class, 'upcomingEvents']);
        Route::get('/all-events', [HomeController::class, 'allEvents']);
        Route::get('/pending-events', [HomeController::class, 'pendingEvents']);
        Route::get('/event-detail/{eventId}', [HomeController::class, 'singleEvent']);
        Route::get('/event-participants/{eventId}', [HomeController::class, 'eventParticipants']);

        // Show Category Related data
        Route::get('/all-category-data', [HomeController::class, 'categoryData']);
        Route::get('/all-category-data/{categoryId}', [HomeController::class, 'SingleCategoryData']);
        // Show only Category
        Route::get('/all-category', [HomeController::class, 'category']);

        // List Of province
        Route::get('/provinces', [HomeController::class, 'provinces']);

        // Show Event Food
        Route::get('/food', [HomeController::class, 'foods']);
        Route::get('/all-food', [HomeController::class, 'allFoods']);
        Route::get('/food-detail/{foodId}', [HomeController::class, 'singleFood']);

        // Notification routes
        Route::get('/notification/list', [NotificationController::class, 'getNotifications']);
        Route::post('/notifications/read', [NotificationController::class, 'markAsRead']);
    }
);










