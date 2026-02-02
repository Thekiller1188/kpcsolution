<script setup>
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import DynamicSection from '@/Components/Home/DynamicSection.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    featuredProducts: Array,
    featuredProducts: Array,
    homepageCategories: Array,
    promotions: Array,
    sections: Array
});
</script>

<template>
    <Head title="Accueil" />

    <GuestLayout>
        <template v-for="section in sections" :key="section.id">
            <DynamicSection 
                v-if="section.is_active"
                :section="section" 
                :categories="homepageCategories" 
                :products="featuredProducts"
                :promotions="promotions"
            />
        </template>
        
        <!-- Fallback if no sections exist (e.g. fresh install before seed) -->
        <div v-if="!sections || sections.length === 0" class="py-12 text-center text-gray-500">
            <p>La page d'accueil est en cours de construction.</p>
        </div>
    </GuestLayout>
</template>
