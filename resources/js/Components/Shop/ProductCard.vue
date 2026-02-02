<script setup>
import { Link } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/CartStore';

defineProps({
    product: Object
});

const cart = useCartStore();
</script>

<template>
    <div class="group relative bg-white border border-gray-100 p-4 transition hover:border-gray-200 hover:shadow-lg">
        <!-- Discount Badge -->
        <div v-if="product.has_active_discount" 
             class="absolute top-2 left-2 bg-accent text-white text-[10px] font-bold px-2 py-1 uppercase rounded-sm z-10">
            -{{ Math.round((1 - product.final_price / product.price) * 100) }}%
        </div>

        <!-- Image Area -->
        <Link :href="route('shop.show', product.slug)" class="block relative aspect-square overflow-hidden mb-4 bg-gray-50">
             <!-- Placeholder Image -->
             <div class="w-full h-full flex items-center justify-center text-gray-200 text-6xl group-hover:scale-105 transition duration-500 overflow-hidden">
                 <img v-if="product.images && product.images[0]" :src="'/' + product.images[0]" class="w-full h-full object-contain" />
                 <span v-else>🎮</span>
             </div>
             
             <!-- Quick Add Overlay (Desktop) -->
             <div @click.prevent="cart.addToCart(product)" class="absolute inset-x-0 bottom-0 translate-y-full group-hover:translate-y-0 transition duration-300 bg-primary/90 text-secondary text-center py-3 font-bold uppercase text-xs cursor-pointer md:flex items-center justify-center hidden hover:bg-primary">
                 Ajouter au panier
             </div>
        </Link>
        
        <!-- Info -->
        <div class="text-left">
            <p class="text-xs text-gray-400 font-bold uppercase mb-1">{{ product.brand || 'SSJ' }}</p>
            <Link :href="route('shop.show', product.slug)" class="block text-sm font-bold text-gray-900 uppercase leading-tight mb-2 hover:text-primary transition line-clamp-2 min-h-[40px]">
                {{ product.name }}
            </Link>
            
            <!-- Campaign Discount Price -->
            <div v-if="product.has_active_discount" class="flex items-baseline gap-2">
                <span class="text-accent font-bold text-lg">{{ product.final_price.toLocaleString() }} DA</span>
                <span class="text-gray-400 text-xs line-through font-medium">{{ product.price.toLocaleString() }} DA</span>
            </div>
            <!-- Regular Price -->
            <div v-else class="flex items-baseline gap-2">
                <span class="text-accent font-bold text-lg">{{ product.price.toLocaleString() }} DA</span>
            </div>
        </div>
    </div>
</template>
