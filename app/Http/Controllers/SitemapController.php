<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $projects = Project::active()->select('slug', 'updated_at')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $xml .= '  <url><loc>' . url('/') . '</loc><changefreq>weekly</changefreq><priority>1</priority></url>' . "\n";
        $xml .= '  <url><loc>' . route('projects.index') . '</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>' . "\n";
        foreach ($projects as $p) {
            $xml .= '  <url><loc>' . route('projects.show', $p->slug) . '</loc><lastmod>' . $p->updated_at->toW3cString() . '</lastmod><changefreq>monthly</changefreq><priority>0.8</priority></url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
            'Charset' => 'UTF-8',
        ]);
    }
}
