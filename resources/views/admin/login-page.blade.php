<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <title>Modern Threads | Admin Login page</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
  <style>
    * { font-family: "Inter", system-ui, sans-serif; }
    
    .toast {
      animation: slideIn 0.3s ease forwards;
    }
    @keyframes slideIn {
      from { transform: translateX(120%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
  </style>
  </head>
  <body>
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
  <div class="w-full max-w-md mx-auto">
    
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
      
      <div class="px-8 pt-8 pb-6 text-center">
        <div class="mx-auto w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center mb-4">
          <i class="fa-solid fa-shield-halved text-white text-3xl"></i>
        </div>
        <h1 class="text-3xl font-semibold text-gray-900">Welcome Admin</h1>
        <p class="text-gray-500 mt-2">Sign in to your account</p>
      </div>

      <div class="p-8">
        <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
          @csrf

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

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i class="fa-solid fa-lock text-gray-400"></i>
              </div>
              <input type="password" 
                     name="password"
                     class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                     placeholder="*********"
                     required>
            </div>
            @error('password')
              <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          <button type="submit"
                  class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3.5 rounded-2xl transition duration-200 flex items-center justify-center gap-2">
            <i class="fa-solid fa-arrow-right"></i>
            Sign In
          </button>


        </form>
      </div>
    </div>

  </div>
  
</div>
  
  <div id="toast-container" class="fixed bottom-6 right-6 z-[100] flex flex-col gap-3"></div>

</body>

  <script>

    function showToast(message, type = 'success') {
      const container = document.getElementById('toast-container');
      
      const toast = document.createElement('div');
      toast.className = `toast flex items-center gap-3 px-5 py-4 rounded-2xl shadow-xl min-w-[280px] text-sm font-medium`;

      if (type === 'success') {
        toast.innerHTML = `
          <div class="w-8 h-8 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="flex-1 text-stone-800">${message}</div>
        `;
        toast.style.backgroundColor = '#f0fdf4';
        toast.style.border = '1px solid #86efac';
      } else {
        toast.innerHTML = `
          <div class="w-8 h-8 bg-red-100 text-red-600 rounded-xl flex items-center justify-center">
            <i class="fa-solid fa-xmark"></i>
          </div>
          <div class="flex-1 text-stone-800">${message}</div>
        `;
        toast.style.backgroundColor = '#fef2f2';
        toast.style.border = '1px solid #fda4af';
      }

      container.appendChild(toast);

      setTimeout(() => {
        toast.style.transition = 'all 0.3s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        setTimeout(() => toast.remove(), 300);
      }, 4000);
    }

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
</html>