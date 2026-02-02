<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    title: String,
    categories: Array
});
</script>

<template>
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 v-if="title" class="text-2xl font-bold uppercase mb-8 text-center tracking-tight text-secondary">
                {{ title }}
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-5 gap-y-12 gap-x-6">
                <Link v-for="cat in categories" :key="cat.slug" :href="`/shop/${cat.slug}`" class="group flex flex-col items-center text-center">
                    <!-- Image Container (Borderless, Clean) -->
                    <div class="w-32 h-32 md:w-48 md:h-40 flex items-center justify-center mb-4 transition duration-300 group-hover:-translate-y-2">
                         <!-- Category Image or Fallback -->
                         <div class="w-full h-full flex items-center justify-center text-6xl drop-shadow-xl filter group-hover:drop-shadow-2xl transition">
                             <img v-if="cat.image_path" :src="`/${cat.image_path}`" class="w-full h-full object-contain" :alt="cat.name" />
                             <!-- Fallback Icons if no image -->
                             <span v-else-if="cat.slug.includes('souris')">🖱️</span>
                             <span v-else-if="cat.slug.includes('casque')">🎧</span>
                             <span v-else-if="cat.slug.includes('clavier')">⌨️</span>
                             <span v-else-if="cat.slug.includes('tapis')">⬛</span>
                             <span v-else-if="cat.slug.includes('manette')">🎮</span>
                             <span v-else-if="cat.slug.includes('micro')">🎙️</span>
                             <span v-else-if="cat.slug.includes('webcam')">📷</span>
                             <span v-else-if="cat.slug.includes('ecran')">🖥️</span>
                             <span v-else>📦</span>
                         </div>
                    </div>
                    <span class="font-bold text-sm md:text-base uppercase text-secondary tracking-widest group-hover:text-primary transition">{{ cat.name }}</span>
                </Link>
            </div>
        </div>
    </div>
</template>
