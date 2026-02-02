<script setup>
import HeroSlider from '@/Components/Home/HeroSlider.vue';
import CategoryGrid from '@/Components/Home/CategoryGrid.vue';
import ProductCarousel from '@/Components/Home/ProductCarousel.vue';
import BundleCard from '@/Components/Shop/BundleCard.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    section: Object,
    categories: Array,
    products: Array,
    promotions: Array
});
</script>

<template>
    <!-- Hero Slider -->
    <div v-if="section.type === 'hero_slider'" class="mb-12">
        <HeroSlider :promotions="section.selected_promotions || promotions.filter(p => p.type === 'hero_slider' && p.is_active)" />
    </div>

    <!-- Category Grid -->
    <div v-if="section.type === 'category_grid'" class="mb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 v-if="section.title" class="text-2xl font-black uppercase mb-8 text-center">{{ section.title }}</h2>
            <CategoryGrid :categories="section.custom_categories || categories" />
        </div>
    </div>

    <!-- Product List with Filtering -->
    <div v-if="section.type === 'product_list' && section.filtered_products" class="mb-12">
        <div class="max-w-7xl mx-auto px-0 sm:px-6 lg:px-8">
            <h2 v-if="section.title" class="text-2xl font-black uppercase mb-8 px-4 sm:px-0">{{ section.title }}</h2>
            
            <ProductCarousel 
                v-if="section.filtered_products.length > 0" 
                :products="section.filtered_products" 
            />
            
            <p v-if="!section.filtered_products || section.filtered_products.length === 0" class="text-center text-gray-500 py-8">
                Aucun produit ne correspond aux critères.
            </p>
        </div>
    </div>

    <!-- Bundle List with Cycling Images -->
    <div v-if="section.type === 'bundle_list' && section.bundles" class="mb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 v-if="section.title" class="text-2xl font-black uppercase mb-8">{{ section.title }}</h2>
            <h2 v-else class="text-2xl font-black uppercase mb-8">Nos Bundles</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <BundleCard v-for="bundle in section.bundles" :key="bundle.id" :bundle="bundle" />
            </div>
        </div>
    </div>

    <!-- Banner with Linked Promotion -->
    <div v-if="section.type === 'banner' && section.promotion" class="mb-12">
         <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <Link :href="section.promotion.link || '/shop'" class="block relative rounded-lg overflow-hidden h-64 flex items-center justify-center"
                  :style="section.promotion.image_path ? `background-image: url('/${section.promotion.image_path}'); background-size: cover; background-position: center;` : 'background: linear-gradient(135deg, #E51923 0%, #1a1a1a 100%);'">
                 <div class="absolute inset-0 bg-black/40"></div>
                 <div class="relative z-10 text-center px-4">
                    <h3 class="text-3xl md:text-5xl font-black text-white uppercase mb-2 drop-shadow-lg">{{ section.promotion.title }}</h3>
                    <p v-if="section.promotion.subtitle" class="text-white md:text-lg mb-6 uppercase tracking-wider drop-shadow">{{ section.promotion.subtitle }}</p>
                    <span class="inline-block px-8 py-3 bg-primary text-secondary font-bold uppercase hover:bg-white hover:text-black transition shadow-lg">
                        Découvrir
                    </span>
                 </div>
            </Link>
        </div>
    </div>

    <!-- Brand Ticker with Custom Brands -->
    <div v-if="section.type === 'brand_ticker'" class="mb-12 py-8 bg-gray-50 border-t border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 overflow-hidden">
            <h2 v-if="section.title" class="text-sm font-bold uppercase text-gray-400 mb-6 text-center tracking-widest">{{ section.title }}</h2>
            <div class="flex justify-between items-center opacity-50 grayscale gap-8 overflow-x-auto" v-if="section.data?.brands">
                <span v-for="(brand, index) in section.data.brands.split('\n').filter(b => b.trim())" :key="index" class="text-2xl font-black whitespace-nowrap">
                    {{ brand.trim().toUpperCase() }}
                </span>
            </div>
            <div v-else class="flex justify-between items-center opacity-50 grayscale gap-8 overflow-x-auto">
                <!-- Fallback if no brands configured -->
                <span class="text-2xl font-black">LOGITECH</span>
                <span class="text-2xl font-black">RAZER</span>
                <span class="text-2xl font-black">CORSAIR</span>
                <span class="text-2xl font-black">HYPERX</span>
                <span class="text-2xl font-black">STEELSERIES</span>
                <span class="text-2xl font-black">ASUS ROG</span>
            </div>
        </div>
    </div>
</template>
