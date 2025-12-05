<section id="services" class="py-20 bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white">
  <div class="container mx-auto px-6">
    <h2 class="text-4xl font-extrabold text-center mb-16 bg-clip-text text-transparent 
               bg-gradient-to-r from-indigo-400 to-pink-500">My Services</h2>

    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
      @foreach ($data->services as $service)
        <div class="relative group p-6 rounded-2xl backdrop-blur-xl bg-white/10 border border-white/10 
                    shadow-lg hover:shadow-pink-500/40 hover:scale-105 transition-all">
          <div class="w-20 h-20 mx-auto flex items-center justify-center rounded-full 
                      bg-gradient-to-tr from-indigo-500 to-pink-500 shadow-lg mb-6 
                      group-hover:animate-bounce">
            <img src="{{ $service->image }}" alt="{{ $service->name }}" class="w-12 h-12 object-contain">
          </div>
          <h5 class="text-xl font-semibold mb-3">{{ $service->name }}</h5>
          <p class="text-gray-300">{{ Str::limit($service->description, 120, '...') }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
