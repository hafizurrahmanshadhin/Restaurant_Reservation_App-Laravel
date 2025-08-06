<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\NotificatioController;
use App\Http\Controllers\Web\Backend\PostController;
use App\Http\Controllers\Web\Backend\EventController;
use App\Http\Controllers\Web\Backend\CategoryController;
use App\Http\Controllers\Web\Backend\ProvinceController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\AdminReportController;
use App\Http\Controllers\Web\Backend\EventBookingController;
use App\Http\Controllers\Web\Backend\ApprovalRequestController;
use App\Http\Controllers\Web\Backend\AdminAdvertismentController;
use App\Http\Controllers\Web\Backend\AdminAdvertisementController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Approval Request for users which role is owner
Route::get('/approval-request', [ApprovalRequestController::class, 'index'])->name('approval-request.index');
Route::post('/update-approval-request-status', [ApprovalRequestController::class, 'UpdateApprovalRequestStatus'])->name('update.approval.request.status');

// Category
Route::get('category', [CategoryController::class, 'index'])->name('category.index');
Route::get('category/create', [CategoryController::class, 'create'])->name('category.create');
Route::post('category/add', [CategoryController::class, 'store'])->name('category.store');
Route::get('category/update/{id}', [CategoryController::class, 'edit'])->name('category.edit');
Route::post('category/update', [CategoryController::class, 'update'])->name('category.update');
Route::delete('category/delete/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
Route::get('category/status/{id}', [CategoryController::class, 'status'])->name('category.status');

// province
Route::get('province', [ProvinceController::class, 'index'])->name('province.index');
Route::get('province/create', [ProvinceController::class, 'create'])->name('province.create');
Route::post('province/add', [ProvinceController::class, 'store'])->name('province.store');
Route::get('province/update/{id}', [ProvinceController::class, 'edit'])->name('province.edit');
Route::post('province/update', [ProvinceController::class, 'update'])->name('province.update');
Route::delete('province/delete/{id}', [ProvinceController::class, 'destroy'])->name('province.destroy');
Route::get('province/status/{id}', [ProvinceController::class, 'status'])->name('province.status');

// event
Route::get('event', [EventController::class, 'index'])->name('event.index');
Route::get('event/create', [EventController::class, 'create'])->name('event.create');
Route::post('event/add', [EventController::class, 'store'])->name('event.store');
Route::get('event/edit/{id}', [EventController::class, 'edit'])->name('event.edit');
Route::post('event/update', [EventController::class, 'update'])->name('event.update');
Route::delete('event/delete/{id}', [EventController::class, 'destroy'])->name('event.destroy');
Route::post('/update-status', [EventController::class, 'updateStatus'])->name('update.status');

// Event Booking
Route::get('event-booking', [EventBookingController::class, 'index'])->name('event.booking.index');
Route::get('event/create', [EventController::class, 'create'])->name('event.create');
Route::post('event/add', [EventController::class, 'store'])->name('event.store');
Route::get('event/update/{id}', [EventController::class, 'edit'])->name('event.edit');
Route::post('event/update', [EventController::class, 'update'])->name('event.update');
Route::delete('event/delete/{id}', [EventController::class, 'destroy'])->name('event.destroy');
Route::get('event/status/{id}', [EventController::class, 'status'])->name('event.status');

//post
Route::get('post', [PostController::class, 'index'])->name('post.index');
Route::get('post/create', [PostController::class, 'create'])->name('post.create');
Route::post('post/add', [PostController::class, 'store'])->name('post.store');
Route::get('post/update/{id}', [PostController::class, 'edit'])->name('post.edit');
Route::post('post/update', [PostController::class, 'update'])->name('post.update');
Route::delete('post/delete/{id}', [PostController::class, 'destroy'])->name('post.destroy');
Route::get('post/status/{id}', [PostController::class, 'status'])->name('post.status');

//Notification

Route::get('/notification/list', [NotificatioController::class, 'getNotifications']);


Route::get('/report/get', [AdminReportController::class, 'index'])->name('admin.report.get');
Route::get('/reports/{reportId}', [AdminReportController::class, 'getReportDescription'])->name('reports.description');
Route::get('report/status/{id}', [AdminReportController::class, 'status'])->name('admin.repoer.status');


Route::get('advertise', [AdminAdvertisementController::class, 'index'])->name('advertise.index');
Route::get('advertise/create', [AdminAdvertisementController::class, 'create'])->name('advertise.create');
Route::post('advertise/add', [AdminAdvertisementController::class, 'store'])->name('advertise.store');
Route::get('advertise/update/{id}', [AdminAdvertisementController::class, 'edit'])->name('advertise.edit');
Route::post('advertise/update', [AdminAdvertisementController::class, 'update'])->name('advertise.update');
Route::delete('advertise/delete/{id}', [AdminAdvertisementController::class, 'destroy'])->name('advertise.destroy');
Route::get('advertise/status/{id}', [AdminAdvertisementController::class, 'status'])->name('advertise.status');

