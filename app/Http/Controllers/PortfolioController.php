<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        $bio = "I am a Laravel enthusiast building clean, simple, and fast web apps.";
        return view('about', compact('bio'));
    }

    public function projects()
    {
        $projects = [
            [
                'title' => 'Task Tracker',
                'description' => 'A minimal task management tool built with Laravel & Blade.',
                'link' => '#',
                'tags' => ['Laravel', 'Blade', 'MySQL']
            ],
            [
                'title' => 'Portfolio Site',
                'description' => 'A responsive personal website showcasing projects and blogs.',
                'link' => '#',
                'tags' => ['HTML', 'CSS', 'Laravel']
            ],
            [
                'title' => 'API Starter',
                'description' => 'A starter REST API with auth and pagination.',
                'link' => '#',
                'tags' => ['Laravel', 'Sanctum', 'REST']
            ],
        ];

        return view('projects', compact('projects'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function blog()
    {
        $posts = [
            [
                'title' => 'Getting Started with Laravel',
                'date' => '2025-08-01',
                'excerpt' => 'Install Laravel, set up routes, controllers, and your first Blade view...',
                'slug' => 'getting-started-laravel'
            ],
            [
                'title' => 'Blade Tips for Clean Views',
                'date' => '2025-08-05',
                'excerpt' => 'Use layouts, components, and directives to keep your templates tidy.',
                'slug' => 'blade-tips-clean-views'
            ],
            [
                'title' => 'Routing Like a Pro',
                'date' => '2025-08-10',
                'excerpt' => 'Learn route names, grouping, and controllers to scale your app.',
                'slug' => 'routing-like-a-pro'
            ],
        ];

        return view('blog', compact('posts'));
    }
}
