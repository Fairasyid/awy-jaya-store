<template>
  <footer class="border-t border-slate-200 pt-16 pb-8" id="footer">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
        <!-- Brand -->
        <div class="lg:col-span-1">
          <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 bg-gradient-to-br from-electric to-neon rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <span class="text-xl font-bold font-[Outfit]">
              <span class="text-slate-900">Awy</span><span class="text-electric">Jaya</span>
            </span>
          </div>
          <p class="text-slate-600 text-sm leading-relaxed mb-6">
            Toko material dan perlengkapan bangunan terlengkap di Tangerang. Kualitas terjamin, harga terbaik.
          </p>
          <div class="flex items-center gap-3">
            <a
              v-for="social in socials"
              :key="social.name"
              :href="social.url"
              class="w-10 h-10 glass rounded-xl flex items-center justify-center text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-all duration-300"
            >
              <span class="text-sm">{{ social.icon }}</span>
            </a>
          </div>
        </div>

        <!-- Links -->
        <div v-for="section in footerSections" :key="section.title">
          <h4 class="text-slate-900 font-semibold font-[Outfit] mb-4">{{ section.title }}</h4>
          <ul class="space-y-3">
            <li v-for="link in section.links" :key="link">
              <a href="#" class="text-slate-600 text-sm hover:text-neon transition-colors duration-300">{{ link }}</a>
            </li>
          </ul>
        </div>
        <!-- Address & Map -->
        <div class="lg:col-span-1">
          <h4 class="text-slate-900 font-semibold font-[Outfit] mb-4">Lokasi Kami</h4>
          <p class="text-slate-600 text-sm mb-2">RG6P+V3J, Jl. Ps. Kemis, Sukaasih, Kec. Ps. Kemis, Kabupaten Tangerang, Banten 15560</p>
          <p class="text-slate-600 text-sm mb-4">Buka: 09.00 - 20.00</p>
          <div class="w-full h-32 rounded-xl overflow-hidden glass">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5734129846787!2d106.535151!3d-6.187797!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ff62a4d57afd%3A0xca8561408c9aafb9!2sToko%20Bangunan%20Awy%20Jaya!5e0!3m2!1sen!2sid!4v1777939263052!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>

      <!-- Bottom Bar -->
      <div class="border-t border-slate-200 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-slate-500 text-sm">© 2026 Toko Bangunan Awy Jaya. All rights reserved.</p>
        <div class="flex items-center gap-6">
          <a href="#" class="text-slate-500 text-sm hover:text-slate-700 transition-colors">Privacy Policy</a>
          <a href="#" class="text-slate-500 text-sm hover:text-slate-700 transition-colors">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>
</template>

<script setup>
const socials = [
  { name: 'Instagram', icon: 'IG', url: '#' },
  { name: 'Twitter', icon: 'X', url: '#' },
  { name: 'Facebook', icon: 'FB', url: '#' },
  { name: 'TikTok', icon: 'TT', url: '#' },
];

const footerSections = [
  {
    title: 'Kategori',
    links: ['Semen', 'Bata & Pasir', 'Pipa & Plumbing', 'Kelistrikan', 'Cat', 'Perkakas'],
  },
  {
    title: 'Informasi',
    links: ['Pengiriman', 'Pembayaran', 'Retur', 'FAQ', 'Hubungi Kami'],
  }
];
</script>
