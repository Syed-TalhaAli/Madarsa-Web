<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Course;
use App\Models\PrayerTime;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $courses = Course::where('is_active', true)->get();
        $prayerTimes = PrayerTime::orderBy('sort_order')->get();
        $announcements = Announcement::latest('published_at')->latest()->take(5)->get();

        return view('home', compact('courses', 'prayerTimes', 'announcements'));
    }
}