@extends('layouts.app-2')

@section('title', 'Edit {{ $product->name }}')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Edit {{$product->name}}</h2>
            <p class="text-gray-500">Update product information</p>
        </div>
        <a href="{{ route('admin.products') }}" 
           class="flex items-center gap-2 text-gray-600 hover:text-gray-900 font-medium">
            ← Back to Products
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <form action="" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select name="category_id" required
                                class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price (Rs.)</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stock</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                        <input type="text" name="color" value="{{ old('color', $product->color) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sizes</label>
                        <input type="text" name="sizes" value="{{ old('sizes', $product->sizes) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300"
                               placeholder="S, M, L, XL">
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="6" 
                                  class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:border-rose-300">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Current Image</label>
                        @if($product->image)
                            <img src="{{ asset('uploads/clothes/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-48 h-48 object-cover rounded-2xl mb-4 border">
                        @endif
                        
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload New Image</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-2xl file:border-0 file:text-sm file:font-medium file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                    </div>
                </div>
            </div>

            <div class="mt-10 flex justify-end gap-4">
                <a href="{{ route('admin.products') }}" 
                   class="px-8 py-3 text-gray-600 hover:bg-gray-100 rounded-2xl font-medium transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="px-8 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl font-medium transition-colors">
                    Update Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection