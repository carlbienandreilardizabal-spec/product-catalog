<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class ProductManager extends Component
{
    use WithPagination, WithFileUploads;

    public string $search    = '';
    public string $filterCat = '';

    public bool $showForm   = false;
    public bool $showDelete = false;
    public ?int $editingId  = null;
    public ?int $deletingId = null;

    public string $name           = '';
    public string $description    = '';
    public string $price          = '';
    public string $original_price = '';
    public string $stock          = '';
    public int    $category_id    = 0;
    public bool   $is_active      = true;
    public bool   $is_featured    = false;
    public $image;
    public string $imageUrl = '';

    protected function rules(): array
    {
        return [
            'name'           => 'required|string|max:255',
            'description'    => 'required|string',
            'price'          => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'category_id'    => 'required|exists:categories,id',
            'is_active'      => 'boolean',
            'is_featured'    => 'boolean',
            'image'          => 'nullable|image|max:2048',
        ];
    }

    public function updatedSearch(): void   { $this->resetPage(); }
    public function updatedFilterCat(): void { $this->resetPage(); }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm  = true;
        $this->editingId = null;
    }

    public function edit(int $id): void
    {
        $product = Product::findOrFail($id);

        $this->editingId      = $id;
        $this->name           = $product->name;
        $this->description    = $product->description;
        $this->price          = (string) $product->price;
        $this->original_price = (string) ($product->original_price ?? '');
        $this->stock          = (string) $product->stock;
        $this->category_id    = $product->category_id;
        $this->is_active      = $product->is_active;
        $this->is_featured    = $product->is_featured;
        $this->imageUrl       = $product->image ?? '';
        $this->image          = null;
        $this->showForm       = true;
    }

    public function save(): void
    {
        $this->validate();

        $imageUrl = $this->imageUrl;

        if ($this->image) {
            $path     = $this->image->store('products', 'public');
            $imageUrl = '/storage/' . $path;
        }

        $data = [
            'name'           => $this->name,
            'slug'           => Str::slug($this->name) . '-' . Str::random(6),
            'description'    => $this->description,
            'price'          => $this->price,
            'original_price' => $this->original_price ?: null,
            'stock'          => $this->stock,
            'category_id'    => $this->category_id,
            'is_active'      => $this->is_active,
            'is_featured'    => $this->is_featured,
            'image'          => $imageUrl ?: null,
        ];

        if ($this->editingId) {
            Product::findOrFail($this->editingId)->update($data);
            session()->flash('success', 'Product updated successfully!');
        } else {
            Product::create($data);
            session()->flash('success', 'Product created successfully!');
        }

        $this->showForm = false;
        $this->resetForm();
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDelete = true;
    }

    public function delete(): void
    {
        if ($this->deletingId) {
            Product::findOrFail($this->deletingId)->delete();
            session()->flash('success', 'Product deleted.');
        }
        $this->showDelete = false;
        $this->deletingId = null;
    }

    public function toggleActive(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->name           = '';
        $this->description    = '';
        $this->price          = '';
        $this->original_price = '';
        $this->stock          = '';
        $this->category_id    = 0;
        $this->is_active      = true;
        $this->is_featured    = false;
        $this->image          = null;
        $this->imageUrl       = '';
        $this->editingId      = null;
        $this->resetValidation();
    }

    public function render()
    {
        $query = Product::with('category');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->filterCat) {
            $query->where('category_id', $this->filterCat);
        }

        return view('livewire.admin.product-manager', [
            'products'   => $query->latest()->paginate(15),
            'categories' => Category::all(),
        ])->layout('layouts.admin');
    }
}
