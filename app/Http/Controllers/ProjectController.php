<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\ProjectRepositoryInterface;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectRepositoryInterface $projectRepository
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['category_id', 'min_price', 'max_price', 'tech', 'search', 'sort']);
        $projects = $this->projectRepository->getActivePaginated($filters, 12);
        $categories = Category::active()->orderBy('sort_order')->get();
        $techOptions = $this->getTechStackOptions();

        return view('projects.index', compact('projects', 'categories', 'techOptions'));
    }

    public function show(string $slug): View
    {
        $project = $this->projectRepository->findBySlug($slug);
        abort_if(!$project, 404);

        $related = $this->projectRepository->getRelated($project, 4);

        return view('projects.show', compact('project', 'related'));
    }

    private function getTechStackOptions(): array
    {
        return \App\Models\Project::active()
            ->whereNotNull('tech_stack')
            ->get()
            ->pluck('tech_stack')
            ->flatten()
            ->unique()
            ->filter()
            ->sort()
            ->values()
            ->toArray();
    }
}
