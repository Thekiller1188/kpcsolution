<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    wishlistItems: Array
});

const removeFromWishlist = (productId) => {
    router.delete(route('wishlist.destroy', productId), {
        preserveScroll: true
    });
};
</script>

<template>
    <Head title="Ma Liste de Souhaits" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-bold uppercase leading-tight text-gray-800">
                Ma Liste de Souhaits
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div v-if="wishlistItems.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div v-for="item in wishlistItems" :key="item.id" class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition">
                            <Link :href="`/product/${item.product.slug}`" class="block aspect-square bg-gray-50">
                                <img v-if="item.product.images && item.product.images[0]" 
                                    :src="'/' + item.product.images[0]" 
                                    :alt="item.product.name"
                                    class="w-full h-full object-contain p-4"
                                >
                            </Link>
                            <div class="p-4">
                                <Link :href="`/product/${item.product.slug}`" class="block">
                                    <h3 class="font-bold text-sm uppercase text-secondary mb-2 line-clamp-2">{{ item.product.name }}</h3>
                                    <p class="text-xs text-gray-500 font-bold uppercase mb-2">{{ item.product.brand }}</p>
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="text-lg font-bold text-accent">{{ item.product.price.toLocaleString() }} DA</span>
                                        <span v-if="item.product.original_price" class="text-sm text-gray-400 line-through">{{ item.product.original_price.toLocaleString() }} DA</span>
                                    </div>
                                </Link>
                                <button 
                                    @click="removeFromWishlist(item.product.id)"
                                    class="w-full py-2 bg-red-500 text-white font-bold uppercase text-sm hover:bg-red-600 transition rounded"
                                >
                                    Retirer
                                </button>
                            </div>
                        </div>
                    </div>

                    <div v-else class="text-center py-12 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-24 h-24 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <p class="text-lg font-bold mb-2">Votre liste de souhaits est vide</p>
                        <p class="mb-6">Ajoutez des produits à votre liste en cliquant sur le cœur ❤️</p>
                        <Link :href="route('shop.index')" class="inline-block px-6 py-3 bg-black text-white font-bold uppercase hover:bg-primary hover:text-black transition rounded">
                            Découvrir la boutique
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
