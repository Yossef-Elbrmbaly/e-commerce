<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductsDashboard extends Component
{
    use WithFileUploads;

    public $showModal    = false;
    public $editModal    = false;
    public $deleteModal  = false;

    public $productId;
    public $name;
    public $description;
    public $price;
    public $stock;
    public $status = 'active';
    public $category_id;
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
        $product             = Product::findOrFail($id);
        $this->productId     = $product->id;
        $this->name          = $product->name;
        $this->description   = $product->description;
        $this->price         = $product->price;
        $this->stock         = $product->stock;
        $this->status        = $product->status;
        $this->category_id   = $product->category_id;
        $this->editModal     = true;
    }

    public function closeEditModal()
    {
        $this->editModal = false;
        $this->resetInputFields();
    }

    public function openDeleteModal($id)
    {
        $this->productId    = $id;
        $this->deleteModal  = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteModal  = false;
        $this->productId    = null;
    }

    private function resetInputFields()
    {
        $this->productId    = null;
        $this->name         = '';
        $this->description  = '';
        $this->price        = '';
        $this->stock        = '';
        $this->status       = 'active';
        $this->category_id  = '';
        $this->image        = null;
    }

    public function saveProduct()
    {
        $this->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'status'      => 'required|in:active,inactive,out_of_stock',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('products', 'public');
        }

        Product::create([
            'name'        => $this->name,
            'description' => $this->description,
            'price'       => $this->price,
            'stock'       => $this->stock,
            'status'      => $this->status,
            'category_id' => $this->category_id,
            'image'       => $imagePath,
        ]);

        $this->closeModal();
        session()->flash('message', 'تمت إضافة المنتج بنجاح.');
    }

    public function updateProduct()
    {
        $this->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'status'      => 'required|in:active,inactive,out_of_stock',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|max:2048',
        ]);

        $product   = Product::findOrFail($this->productId);
        $imagePath = $product->image;

        if ($this->image) {
            $imagePath = $this->image->store('products', 'public');
        }

        $product->update([
            'name'        => $this->name,
            'description' => $this->description,
            'price'       => $this->price,
            'stock'       => $this->stock,
            'status'      => $this->status,
            'category_id' => $this->category_id,
            'image'       => $imagePath,
        ]);

        $this->closeEditModal();
        session()->flash('message', 'تم تعديل المنتج بنجاح.');
    }

    public function deleteProduct()
    {
        Product::findOrFail($this->productId)->delete();
        $this->closeDeleteModal();
        session()->flash('message', 'تم حذف المنتج بنجاح.');
    }

    public function render()
    {
        $products   = Product::with('category')->latest()->get();
        $categories = Category::all();

        return view('livewire.products-dashboard', compact('products', 'categories'));
    }
}
