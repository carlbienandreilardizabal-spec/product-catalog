<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductCatalog extends Component
{
    use WithPagination;

    public string $search     = '';
    public string $category   = '';
    public string $sort       = 'latest';
    public ?Product $selected = null;
    public bool $showModal    = false;

    protected $queryString = ['search', 'category', 'sort'];

    public function updatedSearch(): void   { $this->resetPage(); }
    public function updatedCategory(): void { $this->resetPage(); }
    public function updatedSort(): void     { $this->resetPage(); }

    public function openProduct(int $id): void
    {
        $this->selected  = Product::with('category')->findOrFail($id);
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->selected  = null;
    }

    public function render()
    {
        $query = Product::with('category')->where('is_active', true);

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->category) {
            $query->where('category_id', $this->category);
        }

        $query->when($this->sort === 'latest',     fn($q) => $q->latest())
              ->when($this->sort === 'price_asc',  fn($q) => $q->orderBy('price'))
              ->when($this->sort === 'price_desc', fn($q) => $q->orderByDesc('price'))
              ->when($this->sort === 'popular',    fn($q) => $q->orderByDesc('sold'))
              ->when($this->sort === 'rating',     fn($q) => $q->orderByDesc('rating'));

        return view('livewire.product-catalog', [
            'products'   => $query->paginate(20),
            'categories' => Category::all(),
        ]);
    }
}
