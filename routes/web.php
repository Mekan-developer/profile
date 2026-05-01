<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $about = config('portfolio.about');
    $skills = config('portfolio.skills');
    $services = config('portfolio.services');
    $featuredProjects = config('portfolio.featured_projects');

    return Inertia::render('Home', [
        'about' => $about,
        'skills' => $skills,
        'services' => $services,
        'featuredProjects' => $featuredProjects,
    ]);
});

