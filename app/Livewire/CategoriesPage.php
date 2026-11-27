<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title ('Categories Page - Ecommerce')]
class CategoriesPage extends Component
{
    public function render()
    {
        $categories = \App\Models\Category::where('status', '1')->get();
        return view('livewire.categories-page', compact('categories'));
    }
}
