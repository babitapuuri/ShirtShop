@extends('layouts.app')

@section('title','contact')
@section('content')
<section class="mt-16 lg:mt-20 bg-stone-900 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28">
    <span class="text-xs font-semibold uppercase tracking-widest text-amber-400">Get In Touch</span>
    <h1 class="mt-3 text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight">Contact Us</h1>
    <p class="mt-4 text-stone-300 max-w-xl text-lg">We'd love to hear from you.</p>
  </div>
</section>
<section class="py-16 sm:py-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 lg:gap-16">
    <div>
      <h2 class="text-2xl font-bold mb-6">Send a Message</h2>
      <form class="space-y-5" action="" method="POST">
        @csrf
        <div class="grid sm:grid-cols-2 gap-5">
          <div><label class="block text-sm font-medium text-stone-700 mb-1.5">First Name</label><input type="text" class="w-full px-4 py-3 border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-600/20" name="first_name" placeholder="First name" /></div>
          <div><label class="block text-sm font-medium text-stone-700 mb-1.5">Last Name</label><input type="text" class="w-full px-4 py-3 border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-600/20" name="last_name" placeholder="Last name" /></div>
        </div>
        <div><label class="block text-sm font-medium text-stone-700 mb-1.5">Email</label><input type="email" class="w-full px-4 py-3 border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-600/20" name="email" placeholder="john@example.com" /></div>
        <div><label class="block text-sm font-medium text-stone-700 mb-1.5">Subject</label>
          <select name="subject" class="w-full px-4 py-3 border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-600/20 bg-white">
            <option value="general_inquiry">General Inquiry</option>
            <option value="order_support">Order Support</option>
            <option value="returns">Returns</option>
            <option value="wholesale">Wholesale</option>
          </select>
        </div>
        <div><label class="block text-sm font-medium text-stone-700 mb-1.5">Message</label><textarea name="message" rows="5" class="w-full px-4 py-3 border border-stone-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-600/20 resize-none"></textarea></div>
        <button class="px-8 py-3.5 bg-stone-900 hover:bg-stone-800 text-white text-sm font-semibold rounded-full transition-colors">Send Message</button>
      </form>
    </div>
    <div class="space-y-8">
      <h2 class="text-2xl font-bold mb-6">Reach Us</h2>
      <div class="space-y-6">
        <div><h4 class="font-semibold">Address</h4><p class="text-sm text-stone-500 mt-1">Aitabare<br />Itahari - 4</p></div>
        <div><h4 class="font-semibold">Phone</h4><p class="text-sm text-stone-500 mt-1">+977 9800000000</p></div>
        <div><h4 class="font-semibold">Email</h4><p class="text-sm text-stone-500 mt-1">support@modernthreads.com</p></div>
      </div>
      <div class="bg-stone-50 rounded-2xl p-6"><h3 class="font-semibold mb-3">Business Hours</h3>
        <div class="space-y-2 text-sm"><div class="flex justify-between"><span>Mon–Fri</span><span class="font-medium">9 AM – 6 PM</span></div><div class="flex justify-between"><span>Sat</span><span class="font-medium">10 AM – 4 PM</span></div><div class="flex justify-between"><span>Sun</span><span>Closed</span></div></div>
      </div>
    </div>
  </div>
</section>


@endsection