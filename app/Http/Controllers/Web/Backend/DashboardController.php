<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\User;
use App\Models\Event;
use App\Models\Report;
use App\Models\Category;
use App\Models\Province;
use App\Models\EventBooking;
use App\Models\AdminAdvertisment;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
    * Dashboard Page
    */
    public function index()
    {
        $category = Category::get()->count();
        $province = Province::get()->count();
        $event = Event::get()->count();
        $eventbook = EventBooking::get()->count();
        $advertisemen = AdminAdvertisment::get()->count();
        $report = Report::get()->count();
        $user = User::get()->count();

        $userCounts = User::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                          ->groupBy('month')
                          ->pluck('count', 'month');

        return view('Backend.layout.dashboard', compact('category', 'province', 'event', 'eventbook', 'advertisemen', 'report', 'user', 'userCounts'));
    }
}
