<?php

namespace App\Livewire;

use App\Models\Portfolio;
use App\Models\Project;
use App\Models\Skill;
use Livewire\Component;

class HomePage extends Component
{
    public function render()
    {
        return view('livewire.home-page', [
            'portfolio' => Portfolio::first(),
            'projects' => Project::latest()->take(3)->get(),
            'skills' => Skill::all(),
        ])->layout('layouts.app');
    }
}