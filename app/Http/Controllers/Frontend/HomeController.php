<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Setting;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Service;
use App\Models\Achievement;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $settings = Setting::first();

        $educations = Education::orderByDesc('start_date')->get();

        $experiences = Experience::orderByDesc('start_date')->get();

        $skills = Skill::where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        $projects = Project::where('is_visible', true)
            ->with(['technologies', 'images'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();

        $services = Service::where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        $achievements = Achievement::where('is_visible', true)
            ->orderBy('sort_order')
            ->get();

        $testimonials = Testimonial::where('is_visible', true)->get();

        return view('frontend.home', compact(
            'profile',
            'settings',
            'educations',
            'experiences',
            'skills',
            'projects',
            'services',
            'achievements',
            'testimonials'
        ));
    }
}
