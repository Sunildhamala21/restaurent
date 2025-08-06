<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Sitemap\SitemapGenerator;
use Illuminate\Support\Facades\File;
use App\Actions\BuildSitemap;

class SitemapController extends Controller
{
    public function index()
    {
        $path = public_path('sitemap.xml');

        if (File::exists($path)) {
            $content = File::get($path);

            return response($content)
                ->header('Content-Type', 'application/xml');
        } else {
            abort(404);
        }
    }

    public function generate(BuildSitemap $buildSitemap)
    {
        $buildSitemap->handle();
        session()->flash('success', 'Sitemap generated successfully');

        return to_route('admin.dashboard');
    }
}
