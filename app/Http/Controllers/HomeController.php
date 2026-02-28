<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\ProjectRepositoryInterface;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected ProjectRepositoryInterface $projectRepository
    ) {}

    public function __invoke(): View
    {
        $featured = $this->projectRepository->getFeatured(6);

        return view('home', compact('featured'));
    }
}
