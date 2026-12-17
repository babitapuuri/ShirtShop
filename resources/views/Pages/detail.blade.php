@extends('layouts.app')
@section('title', $cloth->name)
@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 my-40">
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">
    <div>
      <div class="relative aspect-square bg-stone-100 rounded-3xl overflow-hidden mb-6">
        @if($cloth->image)
          <img id="mainImage" src="{{ asset('uploads/clothes/' . $cloth->image) }}" 
               alt="{{ $cloth->name }}" class="w-full h-full object-cover">
        @else
          <div class="w-full h-full bg-gradient-to-br from-stone-200 to-stone-300 flex items-center justify-center">
            <svg class="w-20 h-20 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                    d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
            </svg>
          </div>
        @endif
        <div class="absolute top-6 left-6 bg-amber-600 text-white text-xs font-semibold px-4 py-2 rounded-full">
          New
        </div>
      </div>
    </div>

    <div>
      <div class="flex items-center gap-2 mb-2">
        <span class="text-amber-600 text-sm font-semibold tracking-widest">
          {{ optional($cloth->category)->category_name ?? 'Clothing' }}
        </span>
      </div>
      <h1 class="text-4xl lg:text-5xl font-bold leading-tight">{{ $cloth->name }}</h1>
      <div class="mt-4 flex items-center gap-4">
        <span class="text-3xl font-semibold">Rs.{{ number_format($cloth->price, 2) }}</span>
      </div>

      <div class="mt-8">
        <p class="text-sm font-medium text-stone-600 mb-3">COLOR</p>
        <div class="flex gap-3">
          <button class="w-9 h-9 bg-{{ strtolower($cloth->color ?? 'stone') === 'black' ? 'black' : 'stone-300' }} rounded-full border-2 border-amber-600 ring-2 ring-offset-2 ring-amber-200"></button>
        </div>
      </div>

      <form id="addToCartForm" action="{{ route('user.addtoCart', $cloth->id) }}" method="POST" class="mt-10">
        @csrf
        <input type="hidden" name="size" id="selectedSize" value="">

        <div class="flex justify-between items-center mb-3">
          <p class="text-sm font-medium text-stone-600">AVAILABLE SIZES</p>
        </div>
        
        <div class="flex flex-wrap gap-3 mb-8" id="sizeButtons">
          @if($cloth->sizes)
            @foreach(explode(',', $cloth->sizes) as $size)
              <button type="button" 
                      onclick="selectSize(this)"
                      data-size="{{ trim($size) }}"
                      class="size-btn px-5 py-3 border border-stone-300 rounded-2xl text-sm font-medium hover:border-stone-400 transition">
                {{ trim($size) }}
              </button>
            @endforeach
          @else
            <p class="text-stone-500">No sizes available</p>
          @endif
        </div>

        <button type="submit"
          class="w-full bg-amber-600 hover:bg-amber-700 transition-all py-4 rounded-3xl text-white font-semibold text-lg flex items-center justify-center gap-3">
          <i class="fa-solid fa-cart-plus"></i>
          ADD TO CART - Rs.{{ number_format($cloth->price, 2) }}
        </button>
      </form>

      <div class="mt-12">
        <h3 class="font-semibold mb-4">Description</h3>
        <p class="text-stone-600 leading-relaxed">{{ $cloth->description }}</p>
      </div>

      <div class="mt-10 grid grid-cols-2 gap-6 text-sm">
        <div>
          <p class="font-medium text-stone-500">Material</p>
          <p class="text-stone-700">Premium Cotton</p>
        </div>
        <div>
          <p class="font-medium text-stone-500">Fit</p>
          <p class="text-stone-700">Oversized</p>
        </div>
        <div>
          <p class="font-medium text-stone-500">Care</p>
          <p class="text-stone-700">Machine wash cold</p>
        </div>
        <div>
          <p class="font-medium text-stone-500">Color</p>
          <p class="text-stone-700">{{ $cloth->color }}</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-3xl font-bold mb-10">You May Also Like</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
function selectSize(el) {
  document.querySelectorAll('.size-btn').forEach(btn => {
    btn.classList.remove('border-amber-600', 'bg-amber-50', 'text-amber-700');
  });
  el.classList.add('border-amber-600', 'bg-amber-50', 'text-amber-700');
  document.getElementById('selectedSize').value = el.dataset.size;
}

document.getElementById('addToCartForm').addEventListener('submit', function(e) {
  const selectedSize = document.getElementById('selectedSize').value;
  
  if (!selectedSize) {
    e.preventDefault();
    showToast('Please select a size', 'error');
  }
});

window.addEventListener('load', () => {
  @if(session('success'))
    showToast("{{ session('success') }}", 'success');
  @endif

  @if(session('error'))
    showToast("{{ session('error') }}", 'error');
  @endif

  @if($errors->any())
    @foreach($errors->all() as $error)
      showToast("{{ $error }}", 'error');
    @endforeach
  @endif
});
</script>
@endpush