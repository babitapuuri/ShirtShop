@extends('layouts.app')

@section('title','Home')
@section('content')
<section class="mt-16 lg:mt-20 relative bg-stone-900 text-white overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-stone-900 via-stone-800 to-amber-900/40"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32 lg:py-44">
    <div class="max-w-2xl">
      <span class="inline-block px-3 py-1 text-xs font-semibold uppercase tracking-widest bg-amber-600 text-white rounded-full mb-6">New Season Collection</span>
      <h1 class="text-4xl sm:text-5xl lg:text-7xl font-bold leading-[1.1] tracking-tight">Define Your<br /><span class="text-amber-400">Style Story</span></h1>
      <p class="mt-6 text-base sm:text-lg text-stone-300 max-w-lg leading-relaxed">Curated pieces that blend timeless craftsmanship with modern edge.</p>
      <div class="mt-8 flex flex-wrap gap-4">
        <a href="{{ route('user.home') }}" class="inline-flex items-center px-8 py-3.5 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-full transition-all">Shop Collection</a>
        <a href="{{ route('user.about') }}" class="inline-flex items-center px-8 py-3.5 border border-stone-500 hover:border-stone-300 text-stone-200 hover:text-white text-sm font-semibold rounded-full transition-all">Our Story</a>
      </div>
    </div>
  </div>
</section>
<section class="py-10 border-b border-stone-100 bg-stone-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
    <div><p class="text-2xl font-bold text-stone-900">Free Shipping</p><p class="text-sm text-stone-500">On orders over $100</p></div>
    <div><p class="text-2xl font-bold text-stone-900">Easy Returns</p><p class="text-sm text-stone-500">30-day return policy</p></div>
    <div><p class="text-2xl font-bold text-stone-900">Secure Checkout</p><p class="text-sm text-stone-500">SSL encrypted</p></div>
    <div><p class="text-2xl font-bold text-stone-900">24/7 Support</p><p class="text-sm text-stone-500">Dedicated team</p></div>
  </div>
</section>
<section class="py-16 sm:py-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between mb-10">
      <div>
        <span class="text-xs font-semibold uppercase tracking-widest text-amber-600">Collection</span>
        <h2 class="mt-2 text-3xl sm:text-4xl font-bold">Featured Pieces</h2>
      </div>
      <a href="{{ route('user.shop') }}" 
         class="hidden sm:inline-flex items-center text-sm font-medium text-stone-600 hover:text-stone-900 gap-1">
        View All &rarr;
      </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
      @forelse($featuredClothes as $cloth)
        <a href="{{ route('user.clothpage', $cloth->id) }}" class="group cursor-pointer">
          <div class="relative aspect-[3/4] bg-stone-100 rounded-2xl overflow-hidden mb-3">
            
            @if($cloth->image)
              <img src="{{ asset('uploads/clothes/' . $cloth->image) }}" 
                   alt="{{ $cloth->name }}"
                   class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            @else
              <div class="w-full h-full bg-gradient-to-br from-stone-200 to-stone-300 flex items-center justify-center">
                <svg class="w-10 h-10 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                        d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                </svg>
              </div>
            @endif

            <button onclick="event.preventDefault(); toggleWishlist(this, {{ $cloth->id }})"
              class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/80 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity hover:bg-white">
              <svg class="w-3.5 h-3.5 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                      d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
              </svg>
            </button>
          </div>

          <p class="text-[10px] text-stone-500 uppercase tracking-wider">
            {{ optional($cloth->category)->category_name ?? 'Clothing' }}
          </p>
          
          <h3 class="text-sm font-semibold text-stone-900 group-hover:text-amber-600 transition-colors mt-1 line-clamp-2">
            {{ $cloth->name }}
          </h3>
          
          <p class="text-sm text-stone-600 mt-1">
            Rs.{{ number_format($cloth->price, 2) }}
          </p>
        </a>
      @empty
        <div class="col-span-full text-center py-12 text-stone-500">
          No featured products available at the moment.
        </div>
      @endforelse
    </div>
  </div>
</section>

<section class="py-16 sm:py-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <span class="text-xs font-semibold uppercase tracking-widest text-amber-600">Stay Connected</span>
    <h2 class="mt-2 text-3xl sm:text-4xl font-bold">Join the Community</h2>
    <p class="mt-4 text-stone-600">Be the first to know about new drops, exclusive offers, and style inspo.</p>
    <form class="mt-8 flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
      <input type="email" placeholder="Enter your email" class="flex-1 px-5 py-3.5 border border-stone-200 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-amber-600/20" />
      <button class="px-8 py-3.5 bg-stone-900 hover:bg-stone-800 text-white text-sm font-semibold rounded-full transition-colors">Subscribe</button>
    </form>
  </div>
</section>

@endsection
