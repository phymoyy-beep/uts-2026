<?php

namespace App\Livewire;

use App\Models\Project;
use Livewire\Component;

class ProjectsPage extends Component
{
    public function render()
    {
        return view('livewire.projects-page', [
            'projects' => Project::latest()->get(),
        ])->layout('layouts.app');
    }
}