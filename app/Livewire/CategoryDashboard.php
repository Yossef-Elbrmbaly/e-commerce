<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;

class CategoryDashboard extends Component
{
    use WithFileUploads;

    public $showModal = false;

    public $editModal = false;

    public $deleteModal = false;

    public $categoryId;

    public $name;

    public $description;

    public $image;

    public function openModal()
    {
        $this->resetInputFields();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetInputFields();
    }

    public function openEditModal($id)
    {
        $category = Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description;
        $this->editModal = true;
    }

    public function closeEditModal()
    {
        $this->editModal = false;
        $this->resetInputFields();
    }

    public function openDeleteModal($id)
    {
        $this->categoryId = $id;
        $this->deleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteModal = false;
        $this->categoryId = null;
    }

    private function resetInputFields()
    {
        $this->categoryId = null;
        $this->name = '';
        $this->description = '';
        $this->image = null;
    }

    public function saveCategory()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|max:2048',
        ]);

        $imagePath = $this->image->store('categories', 'public');

        Category::create([
            'name' => $this->name,
            'description' => $this->description,
            'image' => $imagePath,
        ]);

        $this->closeModal();
        session()->flash('message', 'تمت إضافة الفئة بنجاح.');
    }

    public function updateCategory()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $category = Category::findOrFail($this->categoryId);

        $imagePath = $category->image;
        if ($this->image) {
            $imagePath = $this->image->store('categories', 'public');
        }

        $category->update([
            'name' => $this->name,
            'description' => $this->description,
            'image' => $imagePath,
        ]);

        $this->closeEditModal();
        session()->flash('message', 'تم تعديل الفئة بنجاح.');
    }

    public function deleteCategory()
    {
        Category::findOrFail($this->categoryId)->delete();
        $this->closeDeleteModal();
        session()->flash('message', 'تم حذف الفئة بنجاح.');
    }

    public function render()
    {
        $categories = Category::latest()->get();

        return view('livewire.category-dashboard', compact('categories'));
    }
}
