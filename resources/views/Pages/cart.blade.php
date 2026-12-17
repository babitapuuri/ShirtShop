@extends('layouts.app')

@section('title', 'Cart')

@section('content')

<section class="mt-16 lg:mt-20 bg-stone-900 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28">
    <span class="text-xs font-semibold uppercase tracking-widest text-amber-400">Your Bag</span>
    <h1 class="mt-3 text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight">Shopping Cart</h1>
    <p class="mt-4 text-stone-300 text-lg">{{ count($cartItems) }} item{{ count($cartItems) > 1 ? 's' : '' }} in your bag.</p>
  </div>
</section>

<section class="py-12 sm:py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="lg:grid lg:grid-cols-3 lg:gap-10">

      <div class="lg:col-span-2 space-y-6">
        @if($cartItems->isEmpty())
          <div class="text-center py-20">
            <p class="text-2xl text-stone-400">Your cart is empty</p>
            <a href="{{ route('user.shop') }}" class="mt-6 inline-block px-8 py-3 bg-stone-900 text-white rounded-full">Start Shopping</a>
          </div>
        @else
          @foreach($cartItems as $item)
          <div class="flex gap-4 sm:gap-6 p-4 sm:p-6 border border-stone-200 rounded-2xl">
            <div class="w-20 h-24 sm:w-24 sm:h-28 bg-stone-100 rounded-xl shrink-0 overflow-hidden">
              @if($item->cloth && $item->cloth->image)
                <img src="{{ asset('uploads/clothes/' . $item->cloth->image) }}" 
                     alt="{{ $item->cloth->name }}" 
                     class="w-full h-full object-cover">
              @else
                <div class="w-full h-full flex items-center justify-center">
                  <svg class="w-8 h-8 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                  </svg>
                </div>
              @endif
            </div>

            <div class="flex-1 min-w-0">
              <div class="flex justify-between items-start">
                <div>
                  <p class="text-[10px] text-stone-500 uppercase tracking-wider">
                    {{ optional($item->cloth->category)->category_name ?? 'Clothing' }}
                  </p>
                  <h3 class="text-sm sm:text-base font-semibold">{{ $item->cloth->name ?? 'Product' }}</h3>
                  <p class="text-xs text-stone-500 mt-1">
                    {{ $item->cloth->color ?? '' }} • Size: M
                  </p>
                </div>
                <p class="text-sm font-semibold">Rs. {{ $item->price }}</p>
              </div>

              <div class="mt-6 flex items-center justify-between">
                
                <form action="{{ route('user.removeCartItem',$item->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" 
                          class="text-xs text-stone-400 hover:text-red-500 transition-colors">
                    Remove
                  </button>
                </form>
              </div>
            </div>
          </div>
          @endforeach
        @endif

        <div class="text-center lg:text-left pt-4">
          <a href="{{ route('user.shop') }}" class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 hover:text-stone-900">
            ← Continue Shopping
          </a>
        </div>
      </div>

      <div class="mt-8 lg:mt-0">
        <div class="bg-stone-50 rounded-2xl p-6 sm:p-8 sticky top-28">
          <h2 class="text-lg font-bold mb-6">Order Summary</h2>
          
          <div class="space-y-3 text-sm">
            <div class="flex justify-between">
              <span>Subtotal ({{ count($cartItems) }} items)</span>
              <span class="font-medium">Rs. {{ number_format($cartItems->sum('price'), 2) }}</span>
            </div>
            <div class="flex justify-between">
              <span>Shipping</span>
              <span class="font-medium text-green-600">Free</span>
            </div>
          
            <hr class="border-stone-200 my-4">
            <div class="flex justify-between text-base font-bold">
              <span>Total</span>
              <span>Rs. {{ number_format($cartItems->sum('price') ) }}</span>
            </div>
          </div>

          

          <a href="{{ route('checkout.index') }}" 
             class="mt-6 block w-full py-4 bg-stone-900 hover:bg-black text-white text-center font-semibold rounded-full transition">
            Proceed to Checkout
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
