@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-sm-0 font-size-18">Edit Menu for <span class="text-primary">{{ $restaurant->name }}</span></h4>
                    </div>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('approve.restaurant') }}">Restaurants</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.restaurant.menus', $restaurant->id) }}">Menus</a></li>
                            <li class="breadcrumb-item active">Edit Menu</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Menu Form -->
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="card-title mb-0">
                            <i class="mdi mdi-pencil-circle me-2 text-primary"></i>Edit Menu: {{ $menu->menu_name }}
                        </h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.update.menu') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="menu_name" class="form-label">Menu Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('menu_name') is-invalid @enderror" 
                                       id="menu_name" name="menu_name" placeholder="e.g., Breakfast Menu, Lunch Specials" 
                                       value="{{ old('menu_name', $menu->menu_name) }}" required>
                                @error('menu_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3" 
                                          placeholder="Menu description (optional)">{{ old('description', $menu->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Menu Image</label>
                                @if($menu->image)
                                    <div class="mb-2">
                                        <img src="{{ asset($menu->image) }}" alt="{{ $menu->menu_name }}" style="max-width: 300px; border-radius: 4px;">
                                        <p class="text-muted mt-2"><small>Current Image</small></p>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                <small class="form-text text-muted">Supported formats: JPG, PNG, GIF (Max: 2MB) - Leave empty to keep current image</small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Assign Products to Menu -->
                            <div class="mb-3">
                                <label class="form-label">Assign Products to this Menu</label>
                                
                                <!-- Search Box -->
                                <div class="mb-3">
                                    <input type="text" id="productSearch" class="form-control" placeholder="🔍 Search products by name..." autocomplete="off">
                                </div>

                                <!-- Selected Products Display -->
                                <div class="mb-3" id="selectedProductsContainer" style="display: none;">
                                    <label class="form-label">Selected Products:</label>
                                    <div id="selectedProducts" class="border rounded p-2" style="min-height: 40px; background-color: #f8f9fa;">
                                        <!-- Selected items will appear here as chips -->
                                    </div>
                                </div>

                                <!-- Product List -->
                                <div class="border rounded" style="max-height: 400px; overflow-y: auto;">
                                    <div id="productsList" class="p-2">
                                        @forelse($products as $product)
                                            <div class="product-item p-2 border-bottom cursor-pointer" 
                                                 data-id="{{ $product->id }}" 
                                                 data-name="{{ $product->name }}"
                                                 data-name-lower="{{ strtolower($product->name) }}"
                                                 style="cursor: pointer; transition: background-color 0.2s;">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $product->name }}</strong><br>
                                                        <small class="text-muted">Price: ${{ number_format($product->price, 2) }} | Restaurant: {{ $product->client->name ?? 'N/A' }}</small>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-outline-primary add-product-btn" data-id="{{ $product->id }}">
                                                        <i class="fas fa-plus"></i> Add
                                                    </button>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="p-3 text-center text-muted">No products available</div>
                                        @endforelse
                                    </div>
                                </div>

                                <!-- Hidden container for products -->
                                <div id="productsContainer"></div>

                            <script>
                                let selectedProducts = {
                                    @foreach($assignedProductIds as $id)
                                        @php $product = $products->find($id) @endphp
                                        '{{ $id }}': '{{ $product->name ?? "" }}',
                                    @endforeach
                                };

                                // Initialize display on page load
                                document.addEventListener('DOMContentLoaded', function() {
                                    updateSelectedDisplay();
                                    
                                    // Mark already selected items
                                    Object.keys(selectedProducts).forEach(id => {
                                        const item = document.querySelector(`[data-id="${id}"]`);
                                        if (item) {
                                            item.style.backgroundColor = '#d4edda';
                                            const btn = item.querySelector('.add-product-btn');
                                            btn.innerHTML = '<i class="fas fa-check"></i> Added';
                                            btn.disabled = true;
                                        }
                                    });
                                });

                                // Search functionality
                                document.getElementById('productSearch').addEventListener('keyup', function() {
                                    const searchTerm = this.value.toLowerCase();
                                    const items = document.querySelectorAll('.product-item');
                                    
                                    items.forEach(item => {
                                        const name = item.dataset.nameLower;
                                        if (name.includes(searchTerm) || searchTerm === '') {
                                            item.style.display = 'block';
                                        } else {
                                            item.style.display = 'none';
                                        }
                                    });
                                });

                                // Add product button
                                document.querySelectorAll('.add-product-btn').forEach(btn => {
                                    btn.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        const productId = this.dataset.id;
                                        const productItem = this.closest('.product-item');
                                        const productName = productItem.dataset.name;
                                        
                                        selectedProducts[productId] = productName;
                                        updateSelectedDisplay();
                                        
                                        // Visual feedback
                                        productItem.style.backgroundColor = '#d4edda';
                                        this.innerHTML = '<i class="fas fa-check"></i> Added';
                                        this.disabled = true;
                                    });
                                });

                                // Update selected products display
                                function updateSelectedDisplay() {
                                    const selectedDiv = document.getElementById('selectedProducts');
                                    const container = document.getElementById('selectedProductsContainer');
                                    selectedDiv.innerHTML = '';
                                    
                                    if (Object.keys(selectedProducts).length === 0) {
                                        container.style.display = 'none';
                                        updateHiddenInputs();
                                        return;
                                    }
                                    
                                    container.style.display = 'block';
                                    
                                    Object.entries(selectedProducts).forEach(([id, name]) => {
                                        const chip = document.createElement('span');
                                        chip.className = 'badge bg-primary me-2 mb-2 p-2';
                                        chip.innerHTML = `
                                            ${name}
                                            <button type="button" class="btn-close btn-close-white ms-2" 
                                                    data-id="${id}" style="font-size: 0.7rem;">
                                            </button>
                                        `;
                                        
                                        chip.querySelector('.btn-close').addEventListener('click', function(e) {
                                            e.preventDefault();
                                            delete selectedProducts[id];
                                            updateSelectedDisplay();
                                            
                                            // Reset visual feedback
                                            const item = document.querySelector(`[data-id="${id}"]`);
                                            if (item) {
                                                item.style.backgroundColor = '';
                                                const btn = item.querySelector('.add-product-btn');
                                                btn.innerHTML = '<i class="fas fa-plus"></i> Add';
                                                btn.disabled = false;
                                            }
                                        });
                                        
                                        selectedDiv.appendChild(chip);
                                    });
                                    
                                    updateHiddenInputs();
                                }

                                // Update hidden inputs
                                function updateHiddenInputs() {
                                    const container = document.getElementById('productsContainer');
                                    container.innerHTML = '';
                                    
                                    Object.keys(selectedProducts).forEach(id => {
                                        const input = document.createElement('input');
                                        input.type = 'hidden';
                                        input.name = 'products[]';
                                        input.value = id;
                                        container.appendChild(input);
                                    });
                                }
                            </script>

                            <!-- Hidden fields -->
                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('admin.restaurant.menus', $restaurant->id) }}" class="btn btn-secondary">
                                    <i class="mdi mdi-arrow-left me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="mdi mdi-pencil-circle me-1"></i> Update Menu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
