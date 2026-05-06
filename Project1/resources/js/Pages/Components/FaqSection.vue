<template>
  <section id="faq" class="py-24 relative overflow-hidden bg-slate-50 border-t border-slate-200">
    <!-- Background Elements -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-electric/5 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/3"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="text-center mb-16">
        <h2 class="text-3xl sm:text-4xl font-[Outfit] font-bold mb-4">
          <span class="text-slate-900">Pertanyaan yang Sering</span>
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric to-neon"> Diajukan</span>
        </h2>
        <p class="text-slate-600 max-w-2xl mx-auto">
          Temukan jawaban atas pertanyaan umum seputar pemesanan, pembayaran, dan pengiriman di Toko Bangunan Awy Jaya.
        </p>
      </div>

      <div class="space-y-4">
        <div 
          v-for="(faq, index) in faqs" 
          :key="index"
          class="glass rounded-2xl border border-slate-200 overflow-hidden transition-all duration-300"
          :class="{'border-electric/30 shadow-[0_0_15px_rgba(59,130,246,0.1)]': activeIndex === index}"
        >
          <button 
            @click="toggleFaq(index)"
            class="w-full flex items-center justify-between p-6 text-left"
          >
            <span class="text-slate-900 font-medium pr-4">{{ faq.question }}</span>
            <span class="flex-shrink-0 w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center transition-transform duration-300" :class="{'rotate-180 bg-electric/20 text-electric': activeIndex === index, 'text-slate-600': activeIndex !== index}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </span>
          </button>
          
          <div 
            class="overflow-hidden transition-all duration-300 ease-in-out"
            :style="{ maxHeight: activeIndex === index ? '200px' : '0' }"
          >
            <div class="p-6 pt-0 text-slate-600 text-sm leading-relaxed border-t border-slate-200 mt-2">
              {{ faq.answer }}
            </div>
          </div>
        </div>
      </div>

      <!-- Contact CTA -->
      <div class="mt-12 text-center">
        <p class="text-slate-600 mb-4">Masih punya pertanyaan lain?</p>
        <a 
          href="https://wa.me/6281234567890" 
          target="_blank"
          class="inline-flex items-center gap-2 px-6 py-3 bg-slate-100 border border-slate-300 text-slate-900 font-medium rounded-xl hover:bg-slate-200 transition-colors"
        >
          <svg class="w-5 h-5 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
          </svg>
          Chat via WhatsApp
        </a>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref } from 'vue';

const activeIndex = ref(null);

const toggleFaq = (index) => {
  activeIndex.value = activeIndex.value === index ? null : index;
};

const faqs = [
  {
    question: 'Apakah bisa pesan antar (Delivery)?',
    answer: 'Ya, kami melayani pesan antar untuk wilayah Tangerang dan sekitarnya. Biaya pengiriman akan disesuaikan dengan jarak lokasi pengiriman dari toko kami.'
  },
  {
    question: 'Metode pembayaran apa saja yang tersedia?',
    answer: 'Kami menerima pembayaran secara tunai di toko, transfer bank (BCA, Mandiri, BRI), dan pembayaran digital (QRIS). Pembayaran di tempat (COD) juga tersedia untuk pengiriman tertentu.'
  },
  {
    question: 'Apakah ada minimal pembelian?',
    answer: 'Tidak ada minimal pembelian jika Anda berbelanja langsung di toko. Namun untuk layanan pesan antar, kami menerapkan minimal pembelanjaan sebesar Rp 500.000.'
  },
  {
    question: 'Berapa lama waktu pengiriman?',
    answer: 'Untuk barang ready stock, pengiriman biasanya dilakukan di hari yang sama atau maksimal H+1 setelah pembayaran dikonfirmasi.'
  },
  {
    question: 'Apakah barang yang sudah dibeli bisa ditukar?',
    answer: 'Barang dapat ditukar maksimal 3 hari setelah pembelian dengan menyertakan struk belanja, asalkan barang masih dalam kondisi baik dan belum digunakan. S&K berlaku.'
  }
];
</script>
