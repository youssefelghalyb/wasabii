<?php

namespace Modules\Website\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Core\Models\ShowcaseProject;

class PageController extends Controller
{
    public function home()
    {
        $featured = ShowcaseProject::published()->where('is_featured', true)->limit(3)->get();

        return view('website::pages.home', ['featured' => $featured]);
    }

    public function about()
    {
        return view('website::pages.about');
    }

    public function services()
    {
        return view('website::pages.services');
    }

    public function projects()
    {
        return view('website::pages.projects', ['projects' => ShowcaseProject::published()->get()]);
    }
}
