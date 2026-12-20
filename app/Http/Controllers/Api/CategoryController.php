<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('projects')
            ->select('id', 'name', 'slug', 'projects_count')
            ->get();
        return CategoryResource::collection($categories);
    }
}
