<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'unread' => Message::whereNull('read_at')->count(),
            'messages' => Message::count(),
            'posts' => Post::count(),
            'published' => Post::published()->count(),
            'products' => Product::count(),
            'services' => Service::count(),
            'latest' => Message::latest()->take(6)->get(),
        ]);
    }
}
