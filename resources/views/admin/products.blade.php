@extends('layouts.app-2')

@section('title', 'Products')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Products &amp; Categories</h2>
            <p class="text-gray-500 mt-1">Manage your store inventory</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="switchTab(0)" id="tab-products-btn"
                    class="tab-button px-6 py-3 font-medium rounded-2xl transition-all active-tab">
                Products
            </button>
            <button onclick="switchTab(1)" id="tab-categories-btn"
                    class="tab-button px-6 py-3 font-medium rounded-2xl transition-all">
                Categories
            </button>
        </div>
    </div>

    {{-- Products Tab --}}
    <div id="products-tab" class="tab-content">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div class="relative">
                    <input type="text" id="product-search"
                           class="w-80 pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300 text-sm"
                           placeholder="Search products..." onkeyup="filterProducts()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 01-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <button onclick="showProductModal()" 
                        class="flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-6 py-3 rounded-2xl font-medium transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Product
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product Name</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sizes</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Color</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="products-table" class="divide-y divide-gray-100">
                        @foreach ($products as $product)
                        <tr class="hover:bg-gray-50 transition-colors product-row" data-name="{{ strtolower($product->name) }}">
                            <td class="px-6 py-5 text-sm font-medium text-gray-500">{{ $product->id }}</td>
                            <td class="px-6 py-5">
                                @if($product->image)
                                    <img src="{{ asset('uploads/clothes/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-12 h-12 object-cover rounded-xl">
                                @else
                                    <div class="w-12 h-12 bg-gray-200 rounded-xl flex items-center justify-center text-xs text-gray-500">No Img</div>
                                @endif
                            </td>
                            <td class="px-6 py-5 font-medium">{{ $product->name }}</td>
                            <td class="px-6 py-5 text-sm text-gray-600 max-w-xs truncate">{{ $product->description }}</td>
                            <td class="px-6 py-5">
                                <span class="px-3 py-1 text-xs font-medium bg-blue-100 text-blue-700 rounded-full">{{ $product->sizes }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="px-3 py-1 text-xs font-medium bg-indigo-100 text-indigo-700 rounded-full">
                                    {{ $product->category->category_name ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="px-3 py-1 text-xs font-medium bg-purple-100 text-purple-700 rounded-full">{{ $product->color }}</span>
                            </td>
                            <td class=" py-5 font-medium text-emerald-600">Rs. {{ number_format($product->price) }}</td>
                            <td class="px-6 py-5 text-right space-x-1">
                                <button onclick="editProduct({{ $product->id }})" class="text-blue-600 hover:text-blue-700 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <button onclick="deleteItem('product', {{ $product->id }})" class="text-red-600 hover:text-red-700 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.595 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.595-1.858L5 7m5 4v6m4-6v6m1-10V9a1 1 0 00-1 1v1M12 4v6m2-6v6" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="categories-tab" class="tab-content hidden">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div class="relative">
                    <input type="text" id="category-search"
                           class="w-80 pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300 text-sm"
                           placeholder="Search categories..." onkeyup="filterCategories()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 01-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <button onclick="showCategoryModal()" 
                        class="flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-6 py-3 rounded-2xl font-medium transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Category
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category Name</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Products Count</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="categories-table" class="divide-y divide-gray-100">
                        @foreach($categories as $category)
                        <tr class="hover:bg-gray-50 transition-colors category-row" data-name="{{ strtolower($category->category_name) }}">
                            <td class="px-6 py-5 text-sm font-medium text-gray-500">{{ $category->id }}</td>
                            <td class="px-6 py-5 font-medium">{{ $category->category_name }}</td>
                            <td class="px-6 py-5">
                                <span class="px-3 py-1 text-xs font-medium bg-purple-100 text-purple-700 rounded-full">
                                    {{-- {{ $category->products->count() ?? 0 }} products --}}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-right space-x-1">
                                <button onclick="editCategory({{ $category->id }})" class="text-blue-600 hover:text-blue-700 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <button onclick="deleteItem('category', {{ $category->id }})" class="text-red-600 hover:text-red-700 p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.595 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.595-1.858L5 7m5 4v6m4-6v6m1-10V9a1 1 0 00-1 1v1M12 4v6m2-6v6" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="product-modal" class="fixed inset-0 bg-black/60 hidden flex items-center justify-center z-[200]">
    <div class="bg-white rounded-3xl w-full max-w-lg mx-4 overflow-hidden shadow-2xl">
        <div class="px-8 py-6 border-b">
            <h3 id="product-modal-title" class="text-2xl font-semibold">Add New Product</h3>
        </div>
        
        <form id="product-form" class="p-8 space-y-6" method="POST" enctype="multipart/form-data" action="{{ route('admin.addproduct') }}">
            @csrf
            <input type="hidden" name="id" id="product-id">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                <input type="text" id="product-name" name="name" required class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select id="product-category" name="category_id" required class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Price (Rs.)</label>
                    <input type="number" name="price" id="product-price" required class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Size</label>
                    <input type="text" name="size" id="product-size" required class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
                </div>
            </div>
           



            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="product-description" name="description" rows="3" class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product Image</label>
                <input type="file" name="image" id="product-image" accept="image/*" class="hidden">
                <div onclick="document.getElementById('product-image').click()" 
                     class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:border-rose-300 cursor-pointer transition-colors">
                    <span class="text-rose-600 font-medium">Upload Image</span>
                </div>
            </div>
        </form>

        <div class="px-8 py-6 border-t flex gap-3 justify-end">
            <button onclick="hideModals()" class="px-8 py-3 text-gray-600 hover:bg-gray-100 rounded-2xl font-medium transition-colors">Cancel</button>
            <button onclick="saveProduct()" class="px-8 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl font-medium transition-colors">Save Product</button>
        </div>
    </div>
</div>

<div id="category-modal" class="fixed inset-0 bg-black/60 hidden flex items-center justify-center z-[200]">
    <div class="bg-white rounded-3xl w-full max-w-md mx-4 overflow-hidden shadow-2xl">
        <div class="px-8 py-6 border-b">
            <h3 id="category-modal-title" class="text-2xl font-semibold">Add New Category</h3>
        </div>
        <form id="category-form" class="p-8 space-y-6">
            @csrf
            <input type="hidden" name="id" id="category-id">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                <input type="text" id="category-name" name="category_name" required class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
            </div>
        </form>
        <div class="px-8 py-6 border-t flex gap-3 justify-end">
            <button onclick="hideModals()" class="px-8 py-3 text-gray-600 hover:bg-gray-100 rounded-2xl font-medium transition-colors">Cancel</button>
            <button onclick="saveCategory()" class="px-8 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl font-medium transition-colors">Save Category</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentEditId = null;
    let currentType = null;

    function switchTab(tab) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-button').forEach(el => el.classList.remove('active-tab', 'bg-rose-50', 'text-rose-600'));

        if (tab === 0) {
            document.getElementById('products-tab').classList.remove('hidden');
            document.getElementById('tab-products-btn').classList.add('active-tab', 'bg-rose-50', 'text-rose-600');
        } else {
            document.getElementById('categories-tab').classList.remove('hidden');
            document.getElementById('tab-categories-btn').classList.add('active-tab', 'bg-rose-50', 'text-rose-600');
        }
    }

    function showProductModal(editData = null) {
        currentType = 'product';
        const modal = document.getElementById('product-modal');
        modal.classList.remove('hidden');

    }

    function showCategoryModal(editData = null) {
        currentType = 'category';
        const modal = document.getElementById('category-modal');
        modal.classList.remove('hidden');

    }

    function hideModals() {
        document.getElementById('product-modal').classList.add('hidden');
        document.getElementById('category-modal').classList.add('hidden');
        currentEditId = null;
    }

    function saveProduct() {
        document.getElementById('product-form').submit();
    }

    function saveCategory() {
        document.getElementById('category-form').submit();
    }



    function filterProducts() {
        const term = document.getElementById('product-search').value.toLowerCase();
        document.querySelectorAll('.product-row').forEach(row => {
            row.style.display = row.dataset.name.includes(term) ? '' : 'none';
        });
    }

    function filterCategories() {
        const term = document.getElementById('category-search').value.toLowerCase();
        document.querySelectorAll('.category-row').forEach(row => {
            row.style.display = row.dataset.name.includes(term) ? '' : 'none';
        });
    }

    window.onload = () => {
        switchTab(0);
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === "Escape") hideModals();
    });
</script>

<style>
    .tab-button {
        border: 2px solid transparent;
    }
    .active-tab {
        border-color: #e11d48;
        background-color: #fff1f2;
        color: #e11d48;
    }
    .toast {
        animation: slideIn 0.3s ease forwards;
    }
</style>
@endpush