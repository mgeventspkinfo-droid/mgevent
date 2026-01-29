<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Video;
use App\Models\City;
use App\Models\TeamMember;
use App\Models\Package;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::latest()->take(4)->get();
        $projects = Project::latest()->take(6)->get();
        $testimonials = Testimonial::latest()->get();
        $video = Video::latest()->first();
        $cities = City::where('is_active', true)->latest()->take(1)->get();
        $team_members = TeamMember::where('is_active', true)->orderBy('order')->get();
        $packages = Package::active()->ordered()->get();

        return view('home', compact('services', 'projects', 'testimonials', 'video', 'cities', 'team_members', 'packages'));
    }

    public function showService($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        return view('services.show', compact('service'));
    }

    public function portfolio()
    {
        $projects = Project::latest()->get();
        $categories = $projects->pluck('category')->unique();
        return view('portfolio', compact('projects', 'categories'));
    }

    public function showProject($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        $relatedProjects = Project::where('category', $project->category)
            ->where('id', '!=', $project->id)
            ->latest()
            ->take(3)
            ->get();
        return view('projects.show', compact('project', 'relatedProjects'));
    }

    public function about()
    {
        $team_members = TeamMember::where('is_active', true)->orderBy('order')->get();
        return view('about', compact('team_members'));
    }
}
