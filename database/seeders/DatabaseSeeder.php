<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin login comes from .env (ADMIN_EMAIL / ADMIN_PASSWORD).
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@blackwolf.local')],
            ['name' => env('ADMIN_NAME', 'Admin'), 'password' => Hash::make(env('ADMIN_PASSWORD', str()->random(16)))]
        );

        if (Product::count() === 0) {
            Product::create([
                'name' => 'Veloria City', 'tagline' => 'Handbags, clutches & jewellery for every occasion.',
                'description' => 'An online fashion store for trending bags, bridal clutches and statement jewellery, with nationwide delivery and a shopping experience built to feel safe and simple.',
                'features' => ['Nationwide delivery with cash on delivery', 'Open and check your parcel before you pay', 'Easy 3-day exchange and 24/7 customer support'],
                'url' => 'https://veloriacity.com/', 'status' => 'live', 'logo_letter' => 'V', 'color1' => '#e0b07a', 'color2' => '#f472b6', 'sort' => 1,
            ]);
            Product::create([
                'name' => 'Remotebirdy', 'tagline' => 'Your personal career copilot.',
                'description' => 'A platform that connects talented professionals with remote opportunities, so they can discover jobs, showcase their skills and grow their careers, and employers can find top talent.',
                'features' => ['Free profile to showcase your skills and portfolio', 'Job matching, curated listings and alerts', 'Direct communication with verified employers'],
                'url' => 'https://remotebirdy.com/', 'status' => 'live', 'logo_letter' => 'R', 'color1' => '#9b7bea', 'color2' => '#f59e0b', 'sort' => 2,
            ]);
        }

        if (Service::count() === 0) {
            $rows = [
                ['🏢', 'ERP & Enterprise Software', 'Custom ERP-level systems that bring your operations into one place, so teams work from the same data and processes run smoothly.', ['Custom ERP', 'Workflows', 'Reporting']],
                ['🚗', 'Uber-like On-demand Apps', 'Ride-hailing, delivery and service-booking apps with rider, driver and admin apps, live tracking and payments, built end to end.', ['Ride-hailing', 'Live tracking', 'Marketplaces']],
                ['🛒', 'Shopify Stores & Performance Marketing', 'Shopify stores built to convert, backed by performance marketing that brings in traffic and measures what actually drives sales.', ['Shopify', 'Paid ads', 'Conversion']],
                ['💼', 'Job Portals at Public Scale', 'Job and talent portals made for large public use, with profiles, search, matching and employer tools that stay fast as your audience grows.', ['Job portals', 'Matching', 'Public-scale']],
                ['🎓', 'Learning Platforms', 'Online learning platforms for courses, training and certification, with the tools learners and instructors need to stay engaged.', ['LMS', 'Courses', 'Training']],
                ['📱', 'Mobile, Web & AI', 'Android and iOS apps, fast and secure web apps, and AI features such as chatbots, recommendations and analytics, applied where they create real impact.', ['Android & iOS', 'Web apps', 'AI']],
            ];
            foreach ($rows as $i => [$icon, $title, $desc, $tags]) {
                Service::create(['icon' => $icon, 'title' => $title, 'description' => $desc, 'tags' => $tags, 'sort' => $i + 1]);
            }
        }

        if (Post::count() === 0) {
            Post::create([
                'title' => 'Welcome to the BlackWolf blog',
                'slug' => 'welcome-to-the-blackwolf-blog',
                'excerpt' => 'Notes on building ERP systems, on-demand apps and fast, test-first software.',
                'body' => "We build **ERP-grade software** and **Uber-like apps**, and we ship fast with AI-assisted development.\n\nThis is a sample post. Log in to the admin panel to edit or delete it and publish your own articles.\n\n## What you will read here\n\n- How we ship test versions quickly\n- Lessons from building ERP and on-demand apps\n- Updates on our products\n",
                'is_published' => true, 'published_at' => now(),
            ]);
        }
    }
}
