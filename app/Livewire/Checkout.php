<?php

namespace App\Livewire;

use App\Models\Cart as CartModel;
use App\Models\Order;
use App\Models\OrderItem;
use Livewire\Component;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class Checkout extends Component
{
    public $name;
    public $address;
    public $phone;
    public $payment_method = 'cash';

    public $items;
    public $total;

    public function mount()
    {
        $this->items = CartModel::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($this->items->isEmpty()) {
            return $this->redirect(route('products'), navigate: true);
        }

        $this->total = $this->items->sum(fn($item) => $item->quantity * $item->product->price);
        $this->name  = auth()->user()->name;
        $this->phone = auth()->user()->phone ?? '';
    }

    public function placeOrder()
    {
        $this->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string|max:500',
            'phone'          => 'required|string|max:20',
            'payment_method' => 'required|in:cash,online',
        ]);

        $order = Order::create([
            'user_id'        => auth()->id(),
            'total_price'    => $this->total,
            'status'         => 'pending',
            'address'        => $this->address,
            'payment_method' => $this->payment_method,
        ]);

        foreach ($this->items as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'unit_price' => $item->product->price,
            ]);
            $item->product->decrement('stock', $item->quantity);
        }

        CartModel::where('user_id', auth()->id())->delete();

        if ($this->payment_method === 'cash') {
            return $this->redirect(route('order.success', $order->id), navigate: true);
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = [];
        foreach ($order->items()->with('product')->get() as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'egp',
                    'unit_amount'  => (int) ($item->unit_price * 100),
                    'product_data' => [
                        'name' => $item->product->name,
                    ],
                ],
                'quantity' => $item->quantity,
            ];
        }

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items'           => $lineItems,
            'mode'                 => 'payment',
            'success_url'          => route('order.success', $order->id),
            'cancel_url'           => route('checkout'),
            'metadata'             => ['order_id' => $order->id],
        ]);

        return redirect($session->url);
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}
