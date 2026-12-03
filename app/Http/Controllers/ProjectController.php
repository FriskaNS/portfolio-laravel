<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Menampilkan daftar semua proyek
    public function index(Request $request)
    {
        $query = Project::query();

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $projects = $query->get();
        $categories = Category::all();

        return view('projects.index', compact('projects', 'categories'));
    }
    // Menampilkan detail satu proyek
    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }
}