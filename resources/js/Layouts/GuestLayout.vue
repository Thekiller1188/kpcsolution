<script setup>
import Header from '@/Components/Header.vue';
import Footer from '@/Components/Footer.vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <div class="min-h-screen flex flex-col bg-white">
        <Header :categories="page.props.categories" />

        <main class="flex-grow">
            <slot />
        </main>

        <Footer />
    </div>
</template>
