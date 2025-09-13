<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    public function index()
    {
        $portfolio = [
            'name' => 'John Doe',
            'title' => 'Full Stack Web Developer',
            'email' => 'john.doe@example.com',
            'phone' => '+639074562134',
            'location' => 'PH, Manila',
            'bio' => 'Passionate web developer with 5+ years of experience building modern web applications.',
            'profile_image' => 'https://via.placeholder.com/300x300?text=Your+Photo',
            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],
            'projects' => [
                ['title' => 'Portfolio Website', 'description' => 'A modern portfolio built with Laravel.', 'link' => '#'],
                ['title' => 'E-commerce Site', 'description' => 'Online store using Laravel and Blade templates.', 'link' => '#'],
                ['title' => 'Blog Platform', 'description' => 'Custom blog CMS using Laravel.', 'link' => '#']
            ],
            'experience' => [
                ['role' => 'Web Developer', 'company' => 'Tech Solutions Inc.', 'duration' => '2019 - Present'],
                ['role' => 'Frontend Developer', 'company' => 'Creative Labs', 'duration' => '2017 - 2019']
            ],
            'education' => [
                ['degree' => 'B.S. in Computer Science', 'school' => 'University of the Philippines', 'year' => '2013 - 2017']
            ],
            'social_links' => [
                'linkedin' => 'https://linkedin.com/in/johndoe',
                'github' => 'https://github.com/johndoe',
                'twitter' => 'https://twitter.com/johndoe'
            ]
        ];

        return view('portfolio.index', compact('portfolio'));
    }
}
