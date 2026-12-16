<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects' => Project::count(),
            'skills' => Skill::count(),
            'experiences' => Experience::count(),
            'educations' => Education::count(),
            'services' => Service::count(),
            'achievements' => Achievement::count(),
            'testimonials' => Testimonial::count(),
            'messages' => Message::count(),
            'unread_messages' => Message::where('is_read', false)->count(),
        ];

        $latestMessages = Message::latest()->take(5)->get();

        $latestProjects = Project::latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'latestMessages',
            'latestProjects'
        ));
    }
}



