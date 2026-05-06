<template>
  <div class="min-h-screen bg-slate-50">
    <NavBar :filters="filters" />
    <HeroSection />
    <BrandMarquee />
    <ProductSection :products="products" :categories="categories" :filters="filters" />
    <CategorySection :categories="categories" />
    <!-- <PromoSection /> -->
    <FeatureSection />
    <AboutSection />
    <TestimonialSection :testimonials="testimonials" />
    <FaqSection />
    <!-- <NewsletterSection /> -->
    <FooterSection />
  </div>
</template>

<script setup>
import NavBar from './Components/NavBar.vue';
import HeroSection from './Components/HeroSection.vue';
import BrandMarquee from './Components/BrandMarquee.vue';
import ProductSection from './Components/ProductSection.vue';
import CategorySection from './Components/CategorySection.vue';
import PromoSection from './Components/PromoSection.vue';
import FeatureSection from './Components/FeatureSection.vue';
import AboutSection from './Components/AboutSection.vue';
import TestimonialSection from './Components/TestimonialSection.vue';
import FaqSection from './Components/FaqSection.vue';
import NewsletterSection from './Components/NewsletterSection.vue';
import FooterSection from './Components/FooterSection.vue';

defineProps({
  products: Object,
  categories: Array,
  testimonials: Array,
  filters: Object
});
</script>