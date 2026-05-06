<template>
  <section id="about" class="py-24 relative overflow-hidden bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        <!-- Image Content -->
        <div class="relative">
          <div class="absolute inset-0 bg-gradient-to-tr from-electric/20 to-neon/20 rounded-3xl transform -rotate-3 scale-105"></div>
          <img 
            src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=800&auto=format&fit=crop&q=80" 
            alt="Toko Bangunan Awy Jaya Storefront" 
            class="relative rounded-3xl w-full h-[500px] object-cover shadow-2xl border border-slate-300"
          >
          <div class="absolute -bottom-8 -right-8 glass rounded-2xl p-6 hidden md:block">
            <div class="text-4xl font-bold font-[Outfit] text-slate-900 mb-1">10+</div>
            <div class="text-sm text-slate-600">Tahun Pengalaman</div>
          </div>
        </div>

        <!-- Text Content -->
        <div>
          <div class="inline-flex items-center gap-2 px-4 py-2 glass rounded-full mb-6">
            <span class="w-2 h-2 bg-electric rounded-full"></span>
            <span class="text-sm text-slate-700 font-medium">Tentang Kami</span>
          </div>

          <h2 class="text-3xl sm:text-4xl font-[Outfit] font-bold mb-6">
            <span class="text-slate-900">Lebih dari Sekedar</span><br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric to-neon">Toko Material Biasa</span>
          </h2>

          <p class="text-slate-600 leading-relaxed mb-6">
            Toko Bangunan Awy Jaya hadir untuk memenuhi segala kebutuhan proyek pembangunan dan renovasi Anda. Kami percaya bahwa setiap bangunan yang kokoh bermula dari material yang berkualitas. Itulah mengapa kami hanya menyediakan produk-produk unggulan dari merk terpercaya.
          </p>

          <p class="text-slate-600 leading-relaxed mb-8">
            Berlokasi di Pasar Kemis, Tangerang, kami berkomitmen untuk memberikan pelayanan terbaik, harga yang kompetitif, dan ketersediaan stok yang lengkap. Baik Anda kontraktor profesional maupun individu yang sedang merenovasi rumah, Awy Jaya adalah mitra terbaik Anda.
          </p>

          <div class="grid grid-cols-2 gap-6 mb-8">
            <div class="glass p-4 rounded-xl border border-slate-200">
              <svg class="w-8 h-8 text-electric mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <h4 class="text-slate-900 font-semibold mb-1">Kualitas Terjamin</h4>
              <p class="text-xs text-slate-600">Material asli & berstandar SNI.</p>
            </div>
            <div class="glass p-4 rounded-xl border border-slate-200">
              <svg class="w-8 h-8 text-neon mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <h4 class="text-slate-900 font-semibold mb-1">Pengiriman Cepat</h4>
              <p class="text-xs text-slate-600">Armada siap antar sampai lokasi.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
</script>
