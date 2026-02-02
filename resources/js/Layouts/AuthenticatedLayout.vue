<script setup>
import { ref } from 'vue';
import Header from '@/Components/Header.vue';
import Footer from '@/Components/Footer.vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <div class="min-h-screen flex flex-col bg-white">
        <!-- Main Header -->
        <Header :categories="page.props.categories" />

        <!-- Mobile Page Header (Contextual) -->
        <div v-if="$slots.header" class="bg-secondary text-white py-12 border-b border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </div>

        <!-- Page Content -->
        <main class="flex-grow pb-24">
            <slot />
        </main>

        <Footer />
    </div>
</template>
