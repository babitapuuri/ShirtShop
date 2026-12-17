@extends('layouts.app')

@section('title','about us')
@section('content')
<section class="mt-16 lg:mt-20 bg-stone-900 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28">
    <span class="text-xs font-semibold uppercase tracking-widest text-amber-400">About Us</span>
    <h1 class="mt-3 text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight">Our Story</h1>
    <p class="mt-4 text-stone-300 max-w-xl text-lg">How Modern Threads came to be — and where we're headed.</p>
  </div>
</section>
<section class="py-16 sm:py-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
    <div class="aspect-[4/5] bg-stone-100 rounded-3xl flex items-center justify-center"><p class="text-sm text-stone-400">Brand image</p></div>
    <div class="space-y-6">
      <h2 class="text-3xl sm:text-4xl font-bold">Crafted With Purpose</h2>
      <p class="text-stone-600 leading-relaxed">Modern Threads was born from a simple belief: what you wear should feel as good as it looks. We started in 2020 with a small collection of impeccably crafted tees — and grew into a brand defined by thoughtful design, quality materials, and honest pricing.</p>
      <p class="text-stone-600 leading-relaxed">Every piece is designed in-house and produced in partnership with ethical manufacturers who share our commitment to quality and sustainability.</p>
    </div>
  </div>
</section>
<section class="py-16 sm:py-24 bg-stone-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12"><span class="text-xs font-semibold uppercase tracking-widest text-amber-600">What We Believe</span><h2 class="mt-2 text-3xl sm:text-4xl font-bold">Our Values</h2></div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <div class="bg-white p-8 rounded-2xl border border-stone-100"><h3 class="text-lg font-bold">Quality First</h3><p class="mt-2 text-sm text-stone-600">Premium fabrics, master artisans, pieces built to last.</p></div>
      <div class="bg-white p-8 rounded-2xl border border-stone-100"><h3 class="text-lg font-bold">Sustainable</h3><p class="mt-2 text-sm text-stone-600">Eco-friendly packaging, responsible sourcing, minimal footprint.</p></div>
      <div class="bg-white p-8 rounded-2xl border border-stone-100"><h3 class="text-lg font-bold">Community</h3><p class="mt-2 text-sm text-stone-600">Relationships, not transactions. Every customer is family.</p></div>
    </div>
  </div>
</section>

@endsection