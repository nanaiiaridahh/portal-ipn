<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Commodity;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'commodities' => Commodity::count(),
                'news' => News::count(),
                'announcements' => Announcement::count(),
                'study_programs' => StudyProgram::count(),
                'facilities' => Facility::count(),
                'users' => User::count(),
            ],
            'recentCommodities' => Commodity::query()->latest()->take(5)->get(),
        ]);
    }
}
