<script setup>
import BundleCard from '@/Components/Shop/BundleCard.vue';

const props = defineProps({
    section: Object
});
</script>

<template>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 v-if="section.title" class="text-2xl font-black uppercase mb-6">{{ section.title }}</h2>
            <h2 v-else class="text-2xl font-black uppercase mb-6">Nos Bundles</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <BundleCard v-for="bundle in section.bundles" :key="bundle.id" :bundle="bundle" />
            </div>
        </div>
    </div>
</template>
