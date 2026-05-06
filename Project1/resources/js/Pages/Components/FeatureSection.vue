<template>
  <section class="py-20 sm:py-28 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="features-grid">
        <div
          v-for="(feature, index) in features"
          :key="feature.title"
          class="glass-card rounded-3xl p-8 text-center group animate-fade-in-up"
          :style="{ animationDelay: (index * 0.1) + 's' }"
        >
          <div :class="['w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-5 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3', feature.iconBg]">
            <span class="text-2xl">{{ feature.icon }}</span>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2 font-[Outfit]">{{ feature.title }}</h3>
          <p class="text-slate-600 text-sm leading-relaxed">{{ feature.desc }}</p>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const features = [
  {
    icon: '🚚',
    title: 'Gratis Ongkir',
    desc: 'Pengiriman gratis apabila jarak dari toko maksimal 2 km.',
    iconBg: 'bg-electric/20 text-electric',
  },
  {
    icon: '🏗️',
    title: 'Kualitas Terbaik',
    desc: 'Material bangunan dengan standar kualitas terbaik untuk proyek Anda.',
    iconBg: 'bg-neon/20 text-neon',
  },
  {
    icon: '⚡',
    title: 'Layanan Cepat',
    desc: 'Proses pemesanan dan pengiriman yang cepat dan responsif.',
    iconBg: 'bg-amber/20 text-amber',
  },
  {
    icon: '🔒',
    title: 'Pembayaran Aman',
    desc: 'Transaksi terjamin aman dengan sistem enkripsi terbaik.',
    iconBg: 'bg-purple-500/20 text-purple-500',
  },
];
</script>
