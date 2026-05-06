<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class UsersDashboard extends Component
{
    public $confirmModal = false;
    public $userId;
    public $confirmAction;

    public function openConfirm($id, $action)
    {
        $this->userId        = $id;
        $this->confirmAction = $action;
        $this->confirmModal  = true;
    }

    public function closeConfirm()
    {
        $this->confirmModal  = false;
        $this->userId        = null;
        $this->confirmAction = null;
    }

    public function confirm()
    {
        $user = User::findOrFail($this->userId);

        if ($this->confirmAction === 'promote') {
            $user->update(['role' => 'admin']);
            session()->flash('message', 'تمت ترقية المستخدم إلى أدمن.');
        } else {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                session()->flash('error', 'لا يمكن إزالة الأدمن الوحيد.');
                $this->closeConfirm();
                return;
            }
            $user->update(['role' => 'user']);
            session()->flash('message', 'تمت إزالة صلاحية الأدمن.');
        }

        $this->closeConfirm();
    }

    public function render()
    {
        $users = User::latest()->get();
        return view('livewire.users-dashboard', compact('users'));
    }
}
