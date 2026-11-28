<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Products Page - Ecommerce')]
class ProductsPage extends Component
{
    public function render()
    {
        $categories = \App\Models\Category::where('status', '1')->get();
        $brands = \App\Models\Brand::where('status', '1')->get();
        $products = \App\Models\Product::where('is_active', '1')->get();
        return view('livewire.products-page', compact('categories','products', 'brands'));
    }
}
