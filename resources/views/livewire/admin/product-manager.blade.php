@section('page-title', 'Product Management')
<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="text-lg font-bold text-gray-800">Products</h2>
            <p class="text-sm text-gray-500">Manage your product catalog</p>
        </div>
        <button wire:click="create" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-sm flex items-center gap-2">
            <span>+</span> Add Product
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-4 flex flex-col sm:flex-row gap-3">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search products..."
               class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
        <select wire:model.live="filterCat" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Price</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden sm:table-cell">Stock</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">Sold</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image ?? 'https://placehold.co/48x48/F3F4F6/9CA3AF?text=?' }}"
                                     alt="" class="w-10 h-10 rounded-lg object-cover bg-gray-100 flex-shrink-0">
                                <div>
                                    <p class="font-medium text-gray-800 leading-tight">{{ Str::limit($product->name, 30) }}</p>
                                    @if($product->is_featured)
                                        <span class="text-[10px] text-orange-500 font-medium">⭐ Featured</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell text-gray-600">{{ $product->category->icon }} {{ $product->category->name }}</td>
                        <td class="px-4 py-3">
                            <span class="font-semibold text-orange-500">₱{{ number_format($product->price, 2) }}</span>
                            @if($product->original_price)
                                <br><span class="text-[11px] text-gray-400 line-through">₱{{ number_format($product->original_price, 2) }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden sm:table-cell">
                            <span class="{{ $product->stock <= 5 ? 'text-red-500 font-medium' : 'text-gray-600' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell text-gray-500">{{ number_format($product->sold) }}</td>
                        <td class="px-4 py-3">
                            <button wire:click="toggleActive({{ $product->id }})"
                                    class="px-2 py-0.5 rounded-full text-[11px] font-semibold transition {{ $product->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                {{ $product->is_active ? '● Active' : '○ Inactive' }}
                            </button>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <button wire:click="edit({{ $product->id }})" class="px-2.5 py-1 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-lg text-xs font-medium transition">Edit</button>
                                <button wire:click="confirmDelete({{ $product->id }})" class="px-2.5 py-1 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-xs font-medium transition">Delete</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                            <div class="text-4xl mb-2">📦</div>
                            <p>No products yet. <button wire:click="create" class="text-orange-500 hover:underline">Add one</button></p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-100">{{ $products->links() }}</div>
    </div>

    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800">{{ $editingId ? 'Edit Product' : 'Add New Product' }}</h3>
                    <button wire:click="closeForm" class="text-gray-400 hover:text-gray-600 text-lg">✕</button>
                </div>
                <form wire:submit.prevent="save" class="px-6 py-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Product Name *</label>
                        <input wire:model="name" type="text" placeholder="e.g. Wireless Earbuds Pro"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('name') border-red-400 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Category *</label>
                        <select wire:model="category_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('category_id') border-red-400 @enderror">
                            <option value="">Select category...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Description *</label>
                        <textarea wire:model="description" rows="3" placeholder="Describe the product..."
                                  class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('description') border-red-400 @enderror"></textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Price (₱) *</label>
                            <input wire:model="price" type="number" step="0.01" min="0" placeholder="0.00"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('price') border-red-400 @enderror">
                            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Original Price (₱)</label>
                            <input wire:model="original_price" type="number" step="0.01" min="0" placeholder="Optional"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Stock *</label>
                        <input wire:model="stock" type="number" min="0" placeholder="0"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-300 @error('stock') border-red-400 @enderror">
                        @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Product Image</label>
                        <input wire:model="image" type="file" accept="image/*"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none">
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        @if($image)
                            <div class="mt-2"><img src="{{ $image->temporaryUrl() }}" alt="Preview" class="w-20 h-20 rounded-lg object-cover border border-gray-200"></div>
                        @elseif($imageUrl)
                            <div class="mt-2 flex items-center gap-2">
                                <img src="{{ $imageUrl }}" alt="Current" class="w-20 h-20 rounded-lg object-cover border border-gray-200">
                                <p class="text-xs text-gray-400">Current image</p>
                            </div>
                        @endif
                    </div>
                    <div class="flex gap-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input wire:model="is_active" type="checkbox" class="w-4 h-4 rounded text-orange-500 focus:ring-orange-300">
                            <span class="text-sm text-gray-700">Active</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input wire:model="is_featured" type="checkbox" class="w-4 h-4 rounded text-orange-500 focus:ring-orange-300">
                            <span class="text-sm text-gray-700">Featured</span>
                        </label>
                    </div>
                    <div class="flex gap-2 pt-2 border-t border-gray-100">
                        <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2.5 rounded-xl text-sm transition">
                            {{ $editingId ? '💾 Update Product' : '✓ Create Product' }}
                        </button>
                        <button type="button" wire:click="closeForm" class="px-4 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm hover:bg-gray-50 transition">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($showDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 text-center">
                <div class="text-4xl mb-3">🗑️</div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Delete Product?</h3>
                <p class="text-sm text-gray-500 mb-5">This action cannot be undone.</p>
                <div class="flex gap-2">
                    <button wire:click="delete" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl text-sm transition">Yes, Delete</button>
                    <button wire:click="$set('showDelete', false)" class="flex-1 border border-gray-200 text-gray-600 font-semibold py-2.5 rounded-xl text-sm hover:bg-gray-50 transition">Cancel</button>
                </div>
            </div>
        </div>
    @endif
</div>
