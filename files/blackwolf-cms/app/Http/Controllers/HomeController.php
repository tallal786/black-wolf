<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use App\Models\Service;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('site.home', [
            'products' => Product::where('is_active', true)->orderBy('sort')->get(),
            'services' => Service::where('is_active', true)->orderBy('sort')->get(),
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
        ]);
    }
}
