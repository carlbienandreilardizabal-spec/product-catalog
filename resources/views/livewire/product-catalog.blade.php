<div class="shop-root">

    {{-- ─── PROMO BANNER ─── --}}
    <div class="promo-banner">
        <div class="promo-left">
            <strong>⚡ Flash Sale — Up to 70% OFF</strong>
            <span>Ends in:</span>
            <span class="promo-timer">
                <span class="timer-block" id="th">02</span><span class="timer-sep">:</span>
                <span class="timer-block" id="tm">47</span><span class="timer-sep">:</span>
                <span class="timer-block" id="ts">30</span>
            </span>
        </div>
        <div class="promo-right">
            <span class="promo-tag">Use code <strong>SARI26</strong></span>
        </div>
    </div>

    {{-- ─── SEARCH BAR ─── --}}
    <div class="search-bar-wrap">
        <div class="search-bar-inner">
            <select class="search-cat" wire:model.live="category">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
                @endforeach
            </select>
            <input
                class="search-input"
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search products, brands, categories…"
            />
            <button class="search-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
                Search
            </button>
        </div>
    </div>

    {{-- ─── NAV LINKS ─── --}}
    <div class="shop-nav">
        <div class="shop-nav-inner">
            <a class="shop-nav-link active">🏠 Home</a>
            <a class="shop-nav-link">⚡ Flash Sale <span class="flash-badge">LIVE</span></a>
            <a class="shop-nav-link">🏆 Top Picks</a>
            <a class="shop-nav-link">🆕 New Arrivals</a>
            <a class="shop-nav-link">🏪 Official Stores</a>
            <a class="shop-nav-link">💳 Pay &amp; Earn</a>
            <a class="shop-nav-link">🎁 Gift Center</a>
            <a class="shop-nav-link">📦 Bulk Orders</a>
        </div>
    </div>

    {{-- ─── CATEGORY PILLS ─── --}}
    <div class="cat-bar">
        <div class="cat-bar-inner">
            <button wire:click="$set('category', '')"
                    class="cat-pill {{ $category === '' ? 'active' : '' }}">
                🏪 All
            </button>
            @foreach($categories as $cat)
                <button wire:click="$set('category', '{{ $cat->id }}')"
                        class="cat-pill {{ $category == $cat->id ? 'active' : '' }}">
                    {{ $cat->icon }} {{ $cat->name }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- ─── SORT / RESULTS BAR ─── --}}
    <div class="sort-bar">
        <p class="sort-count"><strong>{{ $products->total() }}</strong> products found</p>
        <div class="sort-right">
            <span class="sort-label">Sort by:</span>
            @foreach(['latest' => 'Latest', 'popular' => 'Popular', 'rating' => 'Top Rated', 'price_asc' => 'Price ↑', 'price_desc' => 'Price ↓'] as $key => $label)
                <button wire:click="$set('sort', '{{ $key }}')"
                        class="sort-btn {{ $sort === $key ? 'active' : '' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- ─── PRODUCT GRID ─── --}}
    <div class="products-wrap">
        @if($products->isEmpty())
            <div class="empty-state">
                <div style="font-size:48px; margin-bottom:12px;">🔍</div>
                <p>No products found</p>
            </div>
        @else
            <div class="product-grid">
                @foreach($products as $product)
                    <div class="product-card" wire:click="openProduct({{ $product->id }})">
                        <div class="product-img">
                            <img src="{{ $product->image ?? 'https://placehold.co/400x400/F3F4F6/9CA3AF?text=No+Image' }}"
                                 alt="{{ $product->name }}">
                            @if($product->discount_percent > 0)
                                <span class="discount-badge">-{{ $product->discount_percent }}%</span>
                            @endif
                            @if($product->is_featured)
                                <span class="hot-badge">⭐ HOT</span>
                            @endif
                        </div>
                        <div class="product-info">
                            <p class="product-cat">{{ $product->category->name }}</p>
                            <p class="product-name">{{ $product->name }}</p>
                            <div>
                                <span class="product-price">₱{{ number_format($product->price, 2) }}</span>
                                @if($product->original_price)
                                    <span class="product-orig">₱{{ number_format($product->original_price, 2) }}</span>
                                @endif
                            </div>
                            <div class="product-meta">
                                <span class="product-rating">★ {{ number_format($product->rating, 1) }}</span>
                                <span class="product-sold">{{ number_format($product->sold) }} sold</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="pagination-wrap">{{ $products->links() }}</div>
        @endif
    </div>

    {{-- ─── PRODUCT MODAL ─── --}}
    @if($showModal && $selected)
        <div class="modal-overlay" wire:click.self="closeModal">
            <div class="modal-box">
                <button wire:click="closeModal" class="modal-close">✕</button>
                <div class="modal-inner">
                    <div class="modal-img-col">
                        <div class="modal-img-wrap">
                            <img src="{{ $selected->image ?? 'https://placehold.co/400x400/F3F4F6/9CA3AF?text=No+Image' }}"
                                 alt="{{ $selected->name }}">
                        </div>
                        <div class="modal-badges">
                            @if($selected->discount_percent > 0)
                                <span class="modal-badge red">{{ $selected->discount_percent }}% OFF</span>
                            @endif
                            @if($selected->is_featured)
                                <span class="modal-badge orange">⭐ Featured</span>
                            @endif
                            <span class="modal-badge {{ $selected->stock > 0 ? 'green' : 'red' }}">
                                {{ $selected->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                        </div>
                    </div>
                    <div class="modal-detail">
                        <p class="modal-cat">{{ $selected->category->icon }} {{ $selected->category->name }}</p>
                        <h2 class="modal-title">{{ $selected->name }}</h2>
                        <div class="modal-meta-row">
                            <div class="modal-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <span style="color: {{ $i <= round($selected->rating) ? '#FBBF24' : '#e5e7eb' }}">★</span>
                                @endfor
                                <span class="modal-rating-num">{{ number_format($selected->rating, 1) }}</span>
                            </div>
                            <span class="modal-sep">|</span>
                            <span class="modal-meta-text">{{ number_format($selected->reviews_count) }} reviews</span>
                            <span class="modal-sep">|</span>
                            <span class="modal-meta-text">{{ number_format($selected->sold) }} sold</span>
                        </div>
                        <div class="modal-price-row">
                            <span class="modal-price">₱{{ number_format($selected->price, 2) }}</span>
                            @if($selected->original_price)
                                <span class="modal-orig">₱{{ number_format($selected->original_price, 2) }}</span>
                            @endif
                        </div>
                        @if($selected->discount_percent > 0)
                            <p class="modal-savings">You save ₱{{ number_format($selected->original_price - $selected->price, 2) }}!</p>
                        @endif
                        <div class="modal-desc-block">
                            <p class="modal-desc-label">Description</p>
                            <p class="modal-desc-text">{{ $selected->description }}</p>
                        </div>
                        <div class="modal-stock">
                            <span>Stock:</span>
                            <span class="{{ $selected->stock > 10 ? 'stock-ok' : ($selected->stock > 0 ? 'stock-low' : 'stock-out') }}">
                                {{ $selected->stock > 0 ? $selected->stock . ' available' : 'Out of stock' }}
                            </span>
                        </div>
                        <div class="modal-actions">
                            <button class="modal-btn-primary">🛒 Add to Cart</button>
                            <button class="modal-btn-secondary">♥ Wishlist</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ─── STYLES ─── --}}
    <style>
        .shop-root { background: #f3f4f6; font-size: 14px; }

        /* PROMO BANNER */
        .promo-banner { background: linear-gradient(90deg, #7F1D1D 0%, #DC2626 50%, #EA580C 100%); padding: 8px 16px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
        .promo-left { color: #fff; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 13px; }
        .promo-left strong { font-weight: 600; }
        .promo-right { display: flex; align-items: center; gap: 8px; }
        .promo-tag { background: rgba(255,255,255,0.18); color: #fff; font-size: 11px; padding: 3px 10px; border-radius: 4px; }
        .promo-timer { display: flex; gap: 3px; align-items: center; }
        .timer-block { background: rgba(0,0,0,0.25); color: #fff; font-size: 12px; font-weight: 600; padding: 2px 6px; border-radius: 4px; min-width: 26px; text-align: center; }
        .timer-sep { color: #FECACA; font-weight: 600; }

        /* SEARCH BAR */
        .search-bar-wrap { background: #DC2626; padding: 10px 16px 12px; }
        .search-bar-inner { display: flex; max-width: 860px; margin: 0 auto; border-radius: 6px; overflow: hidden; background: #fff; }
        .search-cat { padding: 0 10px; font-size: 12px; color: #444; border: none; border-right: 1px solid #e5e7eb; background: #f9fafb; cursor: pointer; appearance: none; min-width: 120px; }
        .search-input { flex: 1; padding: 10px 12px; font-size: 13px; border: none; outline: none; color: #1f2937; }
        .search-btn { background: #EA580C; color: #fff; border: none; padding: 0 20px; font-size: 13px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 6px; white-space: nowrap; }
        .search-btn:hover { background: #C2410C; }

        /* SHOP NAV */
        .shop-nav { background: #B91C1C; border-top: 1px solid rgba(255,255,255,0.1); padding: 0 16px; }
        .shop-nav-inner { display: flex; align-items: center; max-width: 1280px; margin: 0 auto; overflow-x: auto; gap: 2px; }
        .shop-nav-link { color: #FECACA; font-size: 12px; padding: 8px 12px; white-space: nowrap; cursor: pointer; border-bottom: 2px solid transparent; text-decoration: none; display: flex; align-items: center; gap: 4px; }
        .shop-nav-link:hover { color: #fff; border-bottom-color: #EA580C; }
        .shop-nav-link.active { color: #fff; border-bottom-color: #fff; font-weight: 500; }
        .flash-badge { background: #EA580C; color: #fff; font-size: 9px; font-weight: 600; padding: 1px 5px; border-radius: 3px; animation: flashpulse 1.4s infinite; }
        @keyframes flashpulse { 0%,100%{opacity:1} 50%{opacity:.6} }

        /* CATEGORY PILLS */
        .cat-bar { background: #fff; border-bottom: 0.5px solid #e5e7eb; padding: 8px 16px; }
        .cat-bar-inner { display: flex; align-items: center; gap: 6px; max-width: 1280px; margin: 0 auto; overflow-x: auto; padding-bottom: 2px; }
        .cat-pill { padding: 5px 13px; border-radius: 999px; font-size: 12px; font-weight: 500; cursor: pointer; border: 0.5px solid #e5e7eb; background: #f9fafb; color: #6b7280; white-space: nowrap; transition: all .15s; }
        .cat-pill:hover { border-color: #DC2626; color: #DC2626; }
        .cat-pill.active { background: #DC2626; color: #fff; border-color: #DC2626; }

        /* SORT BAR */
        .sort-bar { max-width: 1280px; margin: 0 auto; padding: 10px 16px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
        .sort-count { font-size: 13px; color: #6b7280; }
        .sort-count strong { color: #DC2626; }
        .sort-right { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }
        .sort-label { font-size: 11px; color: #6b7280; }
        .sort-btn { padding: 4px 10px; border-radius: 5px; font-size: 12px; font-weight: 500; cursor: pointer; border: 0.5px solid #e5e7eb; background: #f9fafb; color: #6b7280; transition: all .15s; }
        .sort-btn:hover { border-color: #DC2626; color: #DC2626; }
        .sort-btn.active { background: #DC2626; color: #fff; border-color: #DC2626; }

        /* PRODUCT GRID */
        .products-wrap { max-width: 1280px; margin: 0 auto; padding: 0 16px 32px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(145px, 1fr)); gap: 10px; }
        .product-card { background: #fff; border-radius: 12px; border: 0.5px solid #e5e7eb; overflow: hidden; cursor: pointer; transition: border-color .2s, transform .15s; }
        .product-card:hover { border-color: #DC2626; transform: translateY(-2px); }
        .product-img { width: 100%; aspect-ratio: 1/1; background: #f3f4f6; position: relative; overflow: hidden; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s; }
        .product-card:hover .product-img img { transform: scale(1.05); }
        .discount-badge { position: absolute; top: 6px; left: 6px; background: #DC2626; color: #fff; font-size: 10px; font-weight: 600; padding: 1px 5px; border-radius: 3px; }
        .hot-badge { position: absolute; top: 6px; right: 6px; background: #EA580C; color: #fff; font-size: 9px; font-weight: 600; padding: 1px 5px; border-radius: 3px; }
        .product-info { padding: 9px; }
        .product-cat { font-size: 10px; color: #9ca3af; margin-bottom: 2px; }
        .product-name { font-size: 12px; font-weight: 500; color: #111827; line-height: 1.35; margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-price { font-size: 14px; font-weight: 600; color: #DC2626; }
        .product-orig { font-size: 10px; color: #9ca3af; text-decoration: line-through; margin-left: 3px; }
        .product-meta { display: flex; align-items: center; justify-content: space-between; margin-top: 5px; }
        .product-rating { font-size: 10px; color: #EA580C; }
        .product-sold { font-size: 10px; color: #9ca3af; }
        .empty-state { text-align: center; padding: 80px 0; color: #9ca3af; font-size: 16px; font-weight: 500; }
        .pagination-wrap { margin-top: 24px; }

        /* MODAL */
        .modal-overlay { position: fixed; inset: 0; z-index: 50; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(0,0,0,0.55); }
        .modal-box { position: relative; background: #fff; border-radius: 16px; width: 100%; max-width: 720px; max-height: 90vh; overflow-y: auto; box-shadow: 0 24px 64px rgba(0,0,0,0.2); }
        .modal-close { position: absolute; top: 12px; right: 12px; z-index: 10; width: 28px; height: 28px; border-radius: 50%; background: #f3f4f6; border: none; cursor: pointer; font-size: 12px; color: #6b7280; display: flex; align-items: center; justify-content: center; }
        .modal-close:hover { background: #e5e7eb; }
        .modal-inner { display: flex; flex-direction: column; }
        @media(min-width:640px){ .modal-inner { flex-direction: row; } }
        .modal-img-col { background: #f9fafb; padding: 20px; display: flex; flex-direction: column; align-items: center; border-radius: 16px 16px 0 0; }
        @media(min-width:640px){ .modal-img-col { width: 260px; flex-shrink: 0; border-radius: 16px 0 0 16px; } }
        .modal-img-wrap { width: 100%; aspect-ratio: 1/1; background: #fff; border-radius: 10px; overflow: hidden; margin-bottom: 12px; }
        .modal-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .modal-badges { display: flex; gap: 6px; flex-wrap: wrap; justify-content: center; }
        .modal-badge { font-size: 11px; font-weight: 600; padding: 2px 10px; border-radius: 999px; }
        .modal-badge.red { background: #fee2e2; color: #991b1b; }
        .modal-badge.orange { background: #ffedd5; color: #9a3412; }
        .modal-badge.green { background: #dcfce7; color: #166534; }
        .modal-detail { flex: 1; padding: 20px; display: flex; flex-direction: column; }
        .modal-cat { font-size: 11px; color: #EA580C; font-weight: 500; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 4px; }
        .modal-title { font-size: 17px; font-weight: 600; color: #111827; line-height: 1.3; margin-bottom: 12px; }
        .modal-meta-row { display: flex; align-items: center; gap: 8px; padding-bottom: 14px; border-bottom: 0.5px solid #e5e7eb; margin-bottom: 14px; flex-wrap: wrap; }
        .modal-stars { display: flex; align-items: center; gap: 1px; font-size: 14px; }
        .modal-rating-num { font-size: 12px; color: #6b7280; margin-left: 4px; }
        .modal-sep { color: #d1d5db; }
        .modal-meta-text { font-size: 12px; color: #6b7280; }
        .modal-price-row { display: flex; align-items: baseline; gap: 8px; margin-bottom: 4px; }
        .modal-price { font-size: 26px; font-weight: 700; color: #DC2626; }
        .modal-orig { font-size: 13px; color: #9ca3af; text-decoration: line-through; }
        .modal-savings { font-size: 12px; color: #DC2626; font-weight: 500; margin-bottom: 14px; }
        .modal-desc-block { margin-bottom: 14px; }
        .modal-desc-label { font-size: 11px; font-weight: 600; color: #374151; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 5px; }
        .modal-desc-text { font-size: 13px; color: #4b5563; line-height: 1.65; }
        .modal-stock { font-size: 13px; color: #374151; margin-bottom: 18px; display: flex; gap: 6px; }
        .stock-ok { color: #16a34a; font-weight: 500; }
        .stock-low { color: #ca8a04; font-weight: 500; }
        .stock-out { color: #dc2626; font-weight: 500; }
        .modal-actions { display: flex; gap: 8px; margin-top: auto; }
        .modal-btn-primary { flex: 1; background: #DC2626; color: #fff; border: none; font-weight: 600; padding: 11px; border-radius: 10px; font-size: 13px; cursor: pointer; }
        .modal-btn-primary:hover { background: #B91C1C; }
        .modal-btn-secondary { flex: 1; background: #fff; color: #DC2626; border: 1px solid #FECACA; font-weight: 600; padding: 11px; border-radius: 10px; font-size: 13px; cursor: pointer; }
        .modal-btn-secondary:hover { background: #fee2e2; }

        @media(max-width:520px){ .promo-right { display: none; } }
    </style>

    <script>
        (function () {
            let secs = 2 * 3600 + 47 * 60 + 30;
            function tick() {
                const th = document.getElementById('th');
                const tm = document.getElementById('tm');
                const ts = document.getElementById('ts');
                if (!th) return;
                secs--;
                if (secs < 0) secs = 0;
                th.textContent = String(Math.floor(secs / 3600)).padStart(2, '0');
                tm.textContent = String(Math.floor((secs % 3600) / 60)).padStart(2, '0');
                ts.textContent = String(secs % 60).padStart(2, '0');
            }
            setInterval(tick, 1000);
        })();
    </script>

</div>