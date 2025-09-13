@extends('layouts.portfolio')

@section('title', 'Tugade Portfolio')

@section('content')

<!-- Hero Section -->
<section class="hero-section animate-fade-in">
    <div class="container d-flex flex-column align-items-center justify-content-center">
        <img src="{{ asset('images/mark.jpg') }}" alt="Mark Tugade" class="profile-img mb-3 animate-pop-in">
        <h1 class="display-4 mb-3">Mark Tugade</h1>
        <h3 class="mb-4">Newbie Developer</h3>
        <p class="lead mb-4">I just learn and learn about programming and apply it.</p>
    </div>
</section>

<!-- About Section -->
<section id="about" class="section animate-fade-in">
    <div class="container d-flex flex-column align-items-center justify-content-center text-center">
        <h2 class="section-title">About Me</h2>
        <p style="max-width: 600px;">Hello! My name is <strong>Mark Tugade</strong>. I am passionate about web development and have strong skills in <span class="skill-tag">HTML</span>, <span class="skill-tag">CSS</span>, and more. I enjoy building beautiful, responsive, and user-friendly websites.</p>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="section bg-light animate-fade-in">
    <div class="container">
        <h2 class="section-title text-center">My Projects</h2>
        <div class="row justify-content-center">
            <div class="col-md-4 d-flex align-items-stretch">
                <div class="project-card w-100 animate-pop-in">
                    <div class="project-title">Personal Portfolio</div>
                    <div class="project-desc">A modern, responsive portfolio website built with Laravel, HTML, and CSS.</div>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-stretch">
                <div class="project-card w-100 animate-pop-in" style="animation-delay: 0.1s;">
                    <div class="project-title">Landing Page</div>
                    <div class="project-desc">A clean and effective landing page for a startup, focused on conversion and design.</div>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-stretch">
                <div class="project-card w-100 animate-pop-in" style="animation-delay: 0.2s;">
                    <div class="project-title">Blog Platform</div>
                    <div class="project-desc">A simple blog platform with custom CMS features, built using Laravel and Bootstrap.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section animate-fade-in">
    <div class="container d-flex flex-column align-items-center justify-content-center text-center">
        <h2 class="section-title">Get In Touch</h2>
        <p style="max-width: 600px;">Connect with me on social media:</p>
        <div class="social-links social-scale">
            <a href="https://www.facebook.com/tugademarky010/" target="_blank" title="Facebook"><i class="fab fa-facebook-square"></i></a>
            <a href="https://www.instagram.com/markyyy_idk/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://github.com/Winterbanana" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
        </div>
    </div>
</section>

@endsection