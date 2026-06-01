<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\HomePage;
use App\Livewire\ProjectsPage;
use App\Livewire\ProjectDetailPage;
use App\Livewire\ContactPage;

Route::get('/', HomePage::class)
    ->name('home');

Route::get('/projects', ProjectsPage::class)
    ->name('projects');

Route::get('/projects/{slug}', ProjectDetailPage::class)
    ->name('projects.show');

Route::get('/contact', ContactPage::class)
    ->name('contact');