<?php

namespace App\Contracts\Repositories;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface
{
    public function find(int $id): ?Project;

    public function findBySlug(string $slug): ?Project;

    public function getActivePaginated(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function getFeatured(int $limit = 6): Collection;

    public function getRelated(Project $project, int $limit = 4): Collection;
}
