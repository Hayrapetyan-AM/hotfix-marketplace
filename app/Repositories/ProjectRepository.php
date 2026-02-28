<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProjectRepositoryInterface;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function find(int $id): ?Project
    {
        return Project::with(['category', 'screenshots', 'faqs', 'testimonials'])->find($id);
    }

    public function findBySlug(string $slug): ?Project
    {
        return Project::with(['category', 'screenshots', 'faqs', 'testimonials' => fn ($q) => $q->visible()])
            ->active()
            ->where('slug', $slug)
            ->first();
    }

    public function getActivePaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = Project::query()
            ->with('category')
            ->active();

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }
        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['tech'])) {
            $query->whereJsonContains('tech_stack', $filters['tech']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $sort = $filters['sort'] ?? 'newest';
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'popular' => $query->orderByDesc('sales_count'),
            'featured' => $query->orderByDesc('is_featured')->orderByDesc('created_at'),
            default => $query->orderByDesc('created_at'),
        };

        return $query->paginate($perPage);
    }

    public function getFeatured(int $limit = 6): Collection
    {
        return Project::with('category')
            ->active()
            ->featured()
            ->orderByDesc('sales_count')
            ->limit($limit)
            ->get();
    }

    public function getRelated(Project $project, int $limit = 4): Collection
    {
        return Project::with('category')
            ->active()
            ->where('id', '!=', $project->id)
            ->where('category_id', $project->category_id)
            ->orderByDesc('sales_count')
            ->limit($limit)
            ->get();
    }
}
