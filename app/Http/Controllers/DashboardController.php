<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $licenses = $user->licenses()->active()->with('project')->latest()->get();

        return view('dashboard', ['licenses' => $licenses]);
    }

    public function download(Request $request, int $id): StreamedResponse|RedirectResponse
    {
        $license = $request->user()->licenses()->active()->with('project')->findOrFail($id);

        $project = $license->project;
        if (!$project->download_path) {
            return redirect()->route('dashboard')->with('error', 'Download not available for this project.');
        }

        $path = storage_path('app/' . $project->download_path);
        if (!file_exists($path)) {
            return redirect()->route('dashboard')->with('error', 'File not found.');
        }

        $filename = \Illuminate\Support\Str::slug($project->title) . '-v' . $project->version . '.zip';

        return response()->streamDownload(function () use ($path) {
            echo file_get_contents($path);
        }, $filename, [
            'Content-Type' => 'application/zip',
        ]);
    }
}
