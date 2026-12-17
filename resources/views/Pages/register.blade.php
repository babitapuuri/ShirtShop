@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
  <div class="w-full max-w-md mx-auto">
    
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
      
      <div class="px-8 pt-8 pb-6 text-center">
        <div class="mx-auto w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center mb-4">
          <i class="fa-solid fa-user-plus text-white text-3xl"></i>
        </div>
        <h1 class="text-3xl font-semibold text-gray-900">Create Account</h1>
        <p class="text-gray-500 mt-2">Join us and start shopping</p>
      </div>

      <div class="p-8">
        <form method="POST" action="{{ route('user.register') }}" class="space-y-6">
          @csrf

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-user text-gray-400"></i>
              </div>
              <input type="text" 
                     name="full_name"
                     value="{{ old('full_name') }}"
                     class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                     placeholder="John Doe"
                     required>
            </div>
            @error('full_name')
              <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-envelope text-gray-400"></i>
              </div>
              <input type="email" 
                     name="email"
                     value="{{ old('email') }}"
                     class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                     placeholder="you@example.com"
                     required>
            </div>
            @error('email')
              <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                  <i class="fa-solid fa-lock text-gray-400"></i>
                </div>
                <input type="password" 
                       name="password"
                       class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                       placeholder="••••••••"
                       required>
              </div>
              @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                  <i class="fa-solid fa-lock text-gray-400"></i>
                </div>
                <input type="password" 
                       name="password_confirmation"
                       class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                       placeholder="••••••••"
                       required>
              </div>
            </div>
          </div>

          <button type="submit"
                  class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3.5 rounded-2xl transition duration-200">
            Create Account
          </button>

          <div class="text-center">
            <p class="text-sm text-gray-500">
              Already have an account? 
              <a href="{{ route('user.loginpage') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">Sign in</a>
            </p>
          </div>
        </form>
      </div>
    </div>


  </div>
</div>
@endsection