<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use Livewire\WithFileUploads;

class Categories extends Component
{
    use WithFileUploads;
    public function render()
    {
        return view('livewire.categories', [
            'categories' => Category::all(),
        ]);
    }
}
