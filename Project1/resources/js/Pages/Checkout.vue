<template>
  <div class="min-h-screen bg-slate-50">
    <!-- Minimal Top Bar -->
    <div class="glass border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
        <a href="/" class="flex items-center gap-3 group">
          <div class="w-10 h-10 bg-gradient-to-br from-electric to-neon rounded-xl flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
          <span class="text-xl font-bold font-[Outfit] tracking-tight">
            <span class="text-slate-900">Awy</span><span class="text-electric">Jaya</span>
          </span>
        </a>
        <div class="flex items-center gap-2 text-[#25D366] text-sm">
          <!-- WhatsApp icon -->
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
          </svg>
          <span>Order via WhatsApp</span>
        </div>
      </div>
    </div>

    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
      <nav class="flex items-center gap-2 text-sm text-slate-500">
        <a href="/" class="hover:text-electric transition-colors">Home</a>
        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
        <span class="text-slate-700">Checkout</span>
      </nav>
    </div>

    <!-- Empty Cart -->
    <div v-if="cartItems.length === 0" class="max-w-lg mx-auto px-4 py-20 text-center">
      <div class="w-24 h-24 mx-auto rounded-3xl bg-dark-700 flex items-center justify-center mb-6">
        <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
        </svg>
      </div>
      <h2 class="text-2xl font-bold text-slate-900 font-[Outfit] mb-2">Keranjang Kosong</h2>
      <p class="text-slate-600 mb-6">Anda belum menambahkan produk ke keranjang.</p>
      <a href="/products" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-electric to-neon text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-electric/25 transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Lihat Produk
      </a>
    </div>

    <!-- Main Content -->
    <div v-else class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- LEFT COLUMN -->
        <div class="lg:col-span-2 space-y-6">

          <!-- Invoice Header -->
          <div class="glass-card rounded-3xl p-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-electric/5 rounded-full blur-[80px]"></div>
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6">
              <div>
                <div class="flex items-center gap-3 mb-3">
                  <div class="w-12 h-12 bg-gradient-to-br from-electric to-neon rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                  </div>
                  <div>
                    <h2 class="text-xl font-bold text-slate-900 font-[Outfit]">Awy Jaya</h2>
                    <p class="text-slate-500 text-sm">Toko Bangunan & Material</p>
                  </div>
                </div>
                <div class="text-sm text-slate-600 space-y-0.5 mt-4">
                  <p>RG6P+V3J, Jl. Ps. Kemis, Sukaasih</p>
                  <p>Tangerang, Banten 15560</p>
                  <p>Indonesia</p>
                </div>
              </div>
              <div class="bg-[#25D366]/5 border border-[#25D366]/10 rounded-2xl p-5 min-w-[260px]">
                <div class="flex items-center justify-between mb-3">
                  <span class="text-xs font-semibold tracking-widest uppercase text-[#25D366]">Cart Checkout</span>
                  <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-[#25D366]/20 text-[#25D366] uppercase tracking-wider">{{ cartItems.length }} Items</span>
                </div>
                <div class="space-y-2 text-sm">
                  <div class="flex justify-between">
                    <span class="text-slate-500">Tanggal</span>
                    <span class="text-slate-700">{{ currentDate }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-slate-500">Via</span>
                    <span class="text-[#25D366] font-medium">WhatsApp</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Order Items -->
          <div class="glass-card rounded-3xl p-8">
            <div class="flex items-center gap-3 mb-6">
              <div class="w-9 h-9 rounded-xl bg-electric/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-electric" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-slate-900 font-[Outfit]">Detail Pesanan</h3>
              <span class="ml-auto px-2.5 py-1 text-[10px] uppercase font-bold tracking-wider rounded-full bg-electric/10 text-electric">{{ cartItems.length }} produk</span>
            </div>

            <!-- Table Header -->
            <div class="hidden sm:grid grid-cols-12 gap-4 text-xs text-slate-500 uppercase tracking-wider font-semibold pb-3 border-b border-slate-200 mb-2">
              <div class="col-span-5">Produk</div>
              <div class="col-span-2 text-center">Qty</div>
              <div class="col-span-2 text-right">Harga</div>
              <div class="col-span-3 text-right">Total</div>
            </div>

            <!-- Product Rows -->
            <div
              v-for="(item, index) in cartItems"
              :key="item.id"
              class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center py-4"
              :class="index < cartItems.length - 1 ? 'border-b border-slate-200' : ''"
            >
              <div class="sm:col-span-5 flex items-center gap-4">
                <div class="w-14 h-14 bg-dark-700 rounded-xl overflow-hidden flex-shrink-0">
                  <img
                    :src="item.image ? '/storage/' + item.image : '/images/placeholder.png'"
                    :alt="item.name"
                    class="w-full h-full object-contain p-1"
                  />
                </div>
                <div class="min-w-0">
                  <p class="text-slate-900 font-medium text-sm truncate">{{ item.name }}</p>
                  <p class="text-slate-500 text-xs">{{ item.category }}</p>
                </div>
              </div>
              <div class="sm:col-span-2 flex items-center justify-center gap-1.5">
                <button type="button" @click="decrementQuantity(item.id)" class="w-7 h-7 flex items-center justify-center bg-dark-700 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-dark-600 transition-all">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                </button>
                <span class="w-8 text-center text-slate-900 text-sm font-medium">{{ item.quantity }}</span>
                <button type="button" @click="incrementQuantity(item.id)" class="w-7 h-7 flex items-center justify-center bg-dark-700 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-dark-600 transition-all">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
              </div>
              <div class="sm:col-span-2 text-right text-slate-700 text-sm">
                <span class="sm:hidden text-slate-500">Harga: </span>Rp {{ formatPrice(item.price) }}
              </div>
              <div class="sm:col-span-3 text-right flex items-center justify-end gap-2">
                <span class="text-slate-900 font-semibold text-sm">Rp {{ formatPrice(item.price * item.quantity) }}</span>
                <button type="button" @click="removeFromCart(item.id)" class="p-1 text-slate-500 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-all">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Form Pemesan -->
          <div class="glass-card rounded-3xl p-8">
            <h3 class="text-lg font-semibold text-slate-900 font-[Outfit] mb-6">Data Pemesan</h3>
            <div class="space-y-4">
              <div>
                <label class="block text-sm text-slate-600 mb-2">Nama Lengkap</label>
                <input v-model="form.customer_name" type="text" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-electric transition-colors" placeholder="Masukkan nama lengkap">
              </div>
              <div>
                <label class="block text-sm text-slate-600 mb-2">Nomor WhatsApp</label>
                <input v-model="form.customer_phone" type="text" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-electric transition-colors" placeholder="Contoh: 08123456789">
              </div>
              <div>
                <label class="block text-sm text-slate-600 mb-2">Alamat Lengkap</label>
                <textarea v-model="form.customer_address" rows="3" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-electric transition-colors" placeholder="Masukkan alamat lengkap"></textarea>
              </div>
              <div>
                <label class="block text-sm text-slate-600 mb-2">Waktu Pengiriman / Order</label>
                <input v-model="form.delivery_time" type="datetime-local" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-electric transition-colors">
              </div>
              <div>
                <label class="block text-sm text-slate-600 mb-2">Metode Pembayaran</label>
                <select v-model="form.payment_method" class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:border-electric transition-colors">
                  <option value="whatsapp">Cash / Konfirmasi via WhatsApp</option>
                  <option value="qris">QRIS</option>
                  <option value="bank">Transfer Bank</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <!-- RIGHT COLUMN: Summary -->
        <div class="lg:col-span-1">
          <div class="sticky top-6 space-y-6">
            <div class="glass-card rounded-3xl p-7">
              <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-slate-900 font-[Outfit]">Ringkasan</h3>
                <span class="px-2.5 py-1 text-[10px] uppercase font-bold tracking-wider rounded-full bg-electric/10 text-electric">IDR</span>
              </div>

              <div class="text-center mb-6 py-5 bg-gradient-to-br from-electric/5 to-neon/5 rounded-2xl border border-slate-200">
                <p class="text-slate-500 text-xs uppercase tracking-wider mb-1">Total Pembayaran</p>
                <p class="text-3xl font-bold text-slate-900 font-[Outfit]">Rp {{ formatPrice(totalAmount) }}</p>
                <p class="text-xs text-slate-500 mt-1">(termasuk PPN 11%)</p>
              </div>

              <!-- Items summary -->
              <div class="space-y-2 mb-4">
                <div v-for="item in cartItems" :key="'s-'+item.id" class="flex justify-between text-xs">
                  <span class="text-slate-500 truncate mr-2">{{ item.name }} x{{ item.quantity }}</span>
                  <span class="text-slate-600 flex-shrink-0">Rp {{ formatPrice(item.price * item.quantity) }}</span>
                </div>
              </div>

              <div class="space-y-3 mb-6 border-t border-slate-200 pt-4">
                <div class="flex justify-between text-sm">
                  <span class="text-slate-500">Subtotal</span>
                  <span class="text-slate-700">Rp {{ formatPrice(subtotal) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                  <span class="text-slate-500">PPN (11%)</span>
                  <span class="text-slate-700">Rp {{ formatPrice(tax) }}</span>
                </div>
                <div class="border-t border-slate-200 pt-3 flex justify-between text-sm font-semibold">
                  <span class="text-slate-700">Total</span>
                  <span class="text-slate-900">Rp {{ formatPrice(totalAmount) }}</span>
                </div>
              </div>

              <!-- WhatsApp Order Button -->
              <button
                @click="submitOrder"
                :disabled="isLoading"
                class="w-full py-4 rounded-2xl font-semibold text-slate-900 transition-all duration-300 flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#20BA5A] hover:shadow-lg hover:shadow-[#25D366]/30 transform hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <svg v-if="isLoading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                <span v-if="!isLoading">Pesan Sekarang</span>
                <span v-else>Memproses...</span>
              </button>
            </div>

            <div class="glass-card rounded-2xl p-5">
              <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#25D366]/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                  <svg class="w-4 h-4 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                  </svg>
                </div>
                <div>
                  <p class="text-slate-900 text-sm font-medium mb-1">Pesan Mudah & Cepat</p>
                  <p class="text-slate-500 text-xs leading-relaxed">Klik tombol di atas untuk membuka WhatsApp. Pesan Anda sudah otomatis terisi.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useCart } from '../Composables/useCart';
import axios from 'axios';

const {
  items: cartItems,
  subtotal,
  tax,
  totalAmount,
  incrementQuantity,
  decrementQuantity,
  removeFromCart,
  clearCart,
} = useCart();

const isLoading = ref(false);

const form = ref({
  customer_name: '',
  customer_phone: '',
  customer_address: '',
  delivery_time: '',
  payment_method: 'whatsapp',
  items: []
});

const currentDate = computed(() => {
  return new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
});

const formatPrice = (price) => {
  return new Intl.NumberFormat('id-ID').format(Math.round(price));
};

const submitOrder = async () => {
  if (cartItems.value.length === 0) return;
  
  if (!form.value.customer_name || !form.value.customer_phone || !form.value.customer_address || !form.value.delivery_time) {
    alert("Mohon lengkapi semua data pemesan!");
    return;
  }

  form.value.items = cartItems.value.map(item => ({
    id: item.id,
    quantity: item.quantity
  }));

  isLoading.value = true;

  try {
    const response = await axios.post('/checkout', form.value);
    if (response.data.success) {
      clearCart();
      window.open(response.data.wa_url, '_blank');
      window.location.href = '/';
    }
  } catch (error) {
    console.error(error);
    alert('Terjadi kesalahan saat memproses pesanan: ' + (error.response?.data?.message || error.message));
  } finally {
    isLoading.value = false;
  }
};
</script>
