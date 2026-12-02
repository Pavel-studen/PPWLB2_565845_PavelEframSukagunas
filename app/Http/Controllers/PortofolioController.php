<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortofolioController extends Controller
{
    public function home()
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () =>
            Project::with('category')
                ->where('status', 'published')
                ->where('is_featured', true)
                ->latest()->take(6)->get());
        
        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get());

        return view('posts.projects.home', compact('featured', 'skills'));
    }

    public function about()
    {
        return view('posts.projects.about');
    }

    public function education()
    {
        return view('posts.projects.education');
    }

    public function projects(Request $request)
    {
        $query = Project::with('category', 'technologies')
            ->where('status', 'published')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) => $w->where('slug', $c)));
        switch ($request->query('sort')){
            case 'terlama':
                $query->oldest();
                break;
            case 'az':
                $query->orderBy('name');
                break;
            default:
                $query->latest();
        }

        $projects = $query->paginate(9)->withQueryString();

        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get());

        return view('posts.projects.projects', compact('projects', 'categories'));
    }

    public function show(\App\Models\Project $project)
    {
        abort_if($project->status !== 'published', 404);
        $project->load(['category', 'technologies', 'images']);
        return view('posts.projects.portofolio', compact('project'));
    }
}
