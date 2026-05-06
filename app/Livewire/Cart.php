<?php

namespace App\Livewire;

use App\Models\Cart as CartModel;
use Livewire\Component;

class Cart extends Component
{
    public function increment($cartId)
    {
        $item = CartModel::where('id', $cartId)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        $item->increment('quantity');
    }

    public function decrement($cartId)
    {
        $item = CartModel::where('id', $cartId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($item->quantity <= 1) {
            $item->delete();
        } else {
            $item->decrement('quantity');
        }
    }

    public function remove($cartId)
    {
        CartModel::where('id', $cartId)
            ->where('user_id', auth()->id())
            ->delete();
    }

    public function render()
    {
        $items = CartModel::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = $items->sum(fn($item) => $item->quantity * $item->product->price);

        return view('livewire.cart', compact('items', 'total'));
    }
}
