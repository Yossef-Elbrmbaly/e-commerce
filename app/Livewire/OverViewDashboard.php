<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Component;

class OverViewDashboard extends Component
{
    public function render()
    {
        $totalRevenue  = Order::where('status', '!=', 'cancelled')->sum('total_price');
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders   = Order::count();
        $totalUsers    = User::count();

        $recentOrders  = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.over-view-dashboard', compact(
            'totalRevenue',
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalUsers',
            'recentOrders',
        ));
    }
}
