<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class OrdersDashboard extends Component
{
    public $detailsModal = false;
    public $statusModal  = false;
    public $deleteModal  = false;

    public $selectedOrder;
    public $orderId;
    public $newStatus;


    public function openDetailsModal($id)
    {
        $this->selectedOrder = Order::with(['user', 'items.product'])->findOrFail($id);
        $this->detailsModal  = true;
    }

    public function closeDetailsModal()
    {
        $this->detailsModal  = false;
        $this->selectedOrder = null;
    }

    public function openStatusModal($id)
    {
        $order          = Order::findOrFail($id);
        $this->orderId  = $id;
        $this->newStatus = $order->status;
        $this->statusModal = true;
    }

    public function closeStatusModal()
    {
        $this->statusModal = false;
        $this->orderId     = null;
        $this->newStatus   = null;
    }

    public function openDeleteModal($id)
    {
        $this->orderId     = $id;
        $this->deleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteModal = false;
        $this->orderId     = null;
    }


    public function updateStatus()
    {
        $this->validate([
            'newStatus' => 'required|in:pending,shipped,delivered,cancelled',
        ]);

        Order::findOrFail($this->orderId)->update(['status' => $this->newStatus]);
        $this->closeStatusModal();
        session()->flash('message', 'تم تحديث حالة الطلب بنجاح.');
    }

    public function deleteOrder()
    {
        Order::findOrFail($this->orderId)->delete();
        $this->closeDeleteModal();
        session()->flash('message', 'تم حذف الطلب بنجاح.');
    }


    public function render()
    {
        $orders = Order::with(['user', 'items'])->latest()->get();
        return view('livewire.orders-dashboard', compact('orders'));
    }
}
