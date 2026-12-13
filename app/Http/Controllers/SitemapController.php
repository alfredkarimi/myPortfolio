<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('projects.index'), 'priority' => '0.9'],
            ['loc' => route('contact.show'), 'priority' => '0.7'],
            ['loc' => route('resume'), 'priority' => '0.6'],
        ]);

        Project::query()->published()->get()->each(function (Project $project) use ($urls) {
            $urls->push(['loc' => route('projects.show', $project), 'priority' => '0.8', 'lastmod' => $project->updated_at->toAtomString()]);
        });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $url) {
            $xml .= '<url><loc>'.e($url['loc']).'</loc>';
            if (! empty($url['lastmod'])) {
                $xml .= '<lastmod>'.e($url['lastmod']).'</lastmod>';
            }
            $xml .= '<priority>'.$url['priority'].'</priority></url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nDisallow: /admin\n\nSitemap: ".route('sitemap');

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
