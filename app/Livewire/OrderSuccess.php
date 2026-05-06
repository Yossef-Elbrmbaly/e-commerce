<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class OrderSuccess extends Component
{
    public $order;

    public function mount($id)
    {
        $this->order = Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.order-success');
    }
}
