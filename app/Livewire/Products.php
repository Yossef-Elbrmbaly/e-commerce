<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use Livewire\Component;

class Products extends Component
{
    public $selectedCategory = null;

    public function setCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
    }

    public function addToCart($productId)
    {
        $existing = Cart::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->increment('quantity');
        } else {
            Cart::create([
                'user_id'    => auth()->id(),
                'product_id' => $productId,
                'quantity'   => 1,
            ]);
        }

        $this->dispatch('cart-updated');
        session()->flash('added', $productId);
    }

    public function render()
    {
        $categories = Category::all();
        $products   = Product::with('category')
            ->when($this->selectedCategory, fn($q) => $q->where('category_id', $this->selectedCategory))
            ->where('status', 'active')
            ->get();

        return view('livewire.products', compact('products', 'categories'));
    }
}
