@extends('layouts.app')
@section('title', 'Shop')
@section('content')
<section class="mt-16 lg:mt-20 bg-stone-900 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28">
    <span class="text-xs font-semibold uppercase tracking-widest text-amber-400">Collection</span>
    <h1 class="mt-3 text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight">All Products</h1>
    <p class="mt-4 text-stone-300 max-w-xl text-lg">Discover our full range of premium clothing.</p>
  </div>
</section>

<section class="py-12 sm:py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="lg:grid lg:grid-cols-12 lg:gap-10">
      <aside class="lg:col-span-3 hidden lg:block space-y-10">
        <div>
          <h3 class="text-sm font-semibold uppercase tracking-wider mb-4 text-stone-900">Categories</h3>
          <ul class="space-y-3 text-sm" id="categoryList">
            <li class="category-filter text-amber-600 font-medium cursor-pointer" data-category-id="">All Products</li>
            @foreach($categories as $category)
              <li class="category-filter hover:text-stone-900 cursor-pointer transition-colors"
                  data-category-id="{{ $category->id }}">
                {{ $category->category_name }}
              </li>
            @endforeach
          </ul>
        </div>

        <div>
          <h3 class="text-sm font-semibold uppercase tracking-wider mb-4 text-stone-900">Size</h3>
          <div class="flex flex-wrap gap-2" id="sizeFilters">
            @foreach(['XS','S','M','L','XL'] as $size)
              <button class="size-btn px-4 py-2 border border-stone-300 hover:border-stone-400 text-xs font-medium rounded-2xl transition"
                      data-size="{{ $size }}">
                {{ $size }}
              </button>
            @endforeach
          </div>
        </div>

        <div>
          <h3 class="text-sm font-semibold uppercase tracking-wider mb-4 text-stone-900">Price Range</h3>
          <div class="space-y-3 text-sm" id="priceFilters">
            <label class="flex items-center gap-3 cursor-pointer">
              <input type="radio" name="price" class="accent-amber-600" value="" checked>
              <span>All Prices</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
              <input type="radio" name="price" class="accent-amber-600" value="50">
              <span>Under Rs.50</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
              <input type="radio" name="price" class="accent-amber-600" value="100">
              <span>Rs.50 – Rs.100</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
              <input type="radio" name="price" class="accent-amber-600" value="200">
              <span>Rs.100 – Rs.200</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
              <input type="radio" name="price" class="accent-amber-600" value="201">
              <span>Rs.200+</span>
            </label>
          </div>
        </div>

        <button onclick="clearFilters()"
          class="w-full py-3 border border-stone-300 hover:bg-stone-50 rounded-3xl text-sm font-medium transition">
          Clear All Filters
        </button>
      </aside>

      <div class="lg:col-span-9">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-8" id="productsGrid">
          @foreach($clothes as $cloth)
            <a href="{{ route('user.clothpage', $cloth->id) }}" 
               class="group product-card"
               data-category="{{ $cloth->category_id ?? '' }}"
               data-price="{{ $cloth->price }}"
               data-sizes="{{ $cloth->sizes ?? '' }}">  
              <div class="relative aspect-[3/4] bg-stone-100 rounded-3xl overflow-hidden mb-4">
                @if($cloth->image)
                  <img src="{{ asset('uploads/clothes/' . $cloth->image) }}"
                       alt="{{ $cloth->name }}"
                       class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                @else
                  <div class="w-full h-full bg-gradient-to-br from-stone-200 to-stone-300 flex items-center justify-center">
                    <svg class="w-12 h-12 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                    </svg>
                  </div>
                @endif

                <button class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/80 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:bg-white">
                  <i class="fa-solid fa-heart text-stone-700 text-sm"></i>
                </button>
              </div>

              <p class="text-[10px] text-stone-500 uppercase tracking-wider">
                {{ optional($cloth->category)->category_name ?? 'Clothing' }}
              </p>
              <h3 class="text-base font-semibold text-stone-900 group-hover:text-amber-600 transition-colors mt-1 line-clamp-2">
                {{ $cloth->name }}
              </h3>
              <p class="text-lg font-semibold text-stone-700 mt-1">
                Rs.{{ number_format($cloth->price, 2) }}
              </p>
            </a>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
function filterProducts() {
  const selectedCategory = document.querySelector('.category-filter.text-amber-600')?.dataset.categoryId || '';
  const selectedPrice = document.querySelector('input[name="price"]:checked')?.value || '';
  const activeSizes = Array.from(document.querySelectorAll('.size-btn.bg-stone-900')).map(btn => btn.dataset.size);

  document.querySelectorAll('.product-card').forEach(card => {
    let show = true;

    if (selectedCategory && card.dataset.category !== selectedCategory) {
      show = false;
    }

    if (show && selectedPrice) {
      const price = parseFloat(card.dataset.price);
      if (selectedPrice === '50' && price >= 50) show = false;
      else if (selectedPrice === '100' && (price < 50 || price > 100)) show = false;
      else if (selectedPrice === '200' && (price < 100 || price > 200)) show = false;
      else if (selectedPrice === '201' && price < 200) show = false;
    }

    if (show && activeSizes.length > 0) {
      const productSizes = (card.dataset.sizes || '').toUpperCase();
      if (!activeSizes.some(size => productSizes.includes(size))) {
        show = false;
      }
    }

    card.style.display = show ? 'block' : 'none';
  });
}

document.querySelectorAll('.category-filter').forEach(item => {
  item.addEventListener('click', function() {
    document.querySelectorAll('.category-filter').forEach(el => 
      el.classList.remove('text-amber-600', 'font-medium')
    );
    this.classList.add('text-amber-600', 'font-medium');
    filterProducts();
  });
});

document.querySelectorAll('.size-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    this.classList.toggle('bg-stone-900');
    this.classList.toggle('text-white');
    this.classList.toggle('border-stone-900');
    filterProducts();
  });
});

document.querySelectorAll('input[name="price"]').forEach(radio => {
  radio.addEventListener('change', filterProducts);
});

function clearFilters() {
  document.querySelectorAll('.category-filter').forEach(el => 
    el.classList.remove('text-amber-600', 'font-medium')
  );
  document.querySelector('.category-filter[data-category-id=""]').classList.add('text-amber-600', 'font-medium');

  document.querySelectorAll('.size-btn').forEach(btn => {
    btn.classList.remove('bg-stone-900', 'text-white', 'border-stone-900');
  });

  document.querySelector('input[name="price"][value=""]').checked = true;

  document.querySelectorAll('.product-card').forEach(card => {
    card.style.display = 'block';
  });
}
</script>
@endpush