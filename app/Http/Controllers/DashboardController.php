<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Technology;
use App\Models\Project;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('project.dashboard', [
            'totalProjects'  => Project::count(),
            'totalPublished' => Project::where('status', 'published')->count(),
            'totalDraft'     => Project::where('status', 'draft')->count(),
            'totalUsers'     => User::count(),
            'totalMessages'  => Contact::count(),                          
            'unreadMessages' => Contact::where('is_read', false)->count(),
            'latestProjects' => Project::latest()->take(5)->get(),
            'hasFeaturedCache' => Cache::has('portfolio.featured'),
            'hasCategoriesCache' => Cache::has('portfolio.categories'),
            'pendingJobs'    => DB::table('jobs')->count(),
            'failedJobs'     => DB::table('failed_jobs')->count(),
            'totalCategories'   => Category::count(),
            'totalTechnologies' => Technology::count(),
        ]);
    }

    public function clearCache()
    {
        Cache::forget('portfolio.featured');
        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.skills');
        Cache::forget('portfolio.educations');  
        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Cache berhasil dibersihkan!');
    }
}