<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/CartStore';
import Icon from '@/Components/Icon.vue';

const cart = useCartStore();
</script>

<template>
    <Head title="Panier" />

    <GuestLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-black uppercase mb-8">Votre Panier</h1>

                <div v-if="cart.count > 0" class="flex flex-col lg:flex-row gap-8">
                    <!-- Cart Items -->
                    <div class="flex-1 bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                        <div v-for="item in cart.items" :key="item.id + (item.is_bundle ? '-bundle' : '-product')" class="flex items-center gap-4 py-6 border-b border-gray-100 last:border-0">
                            <!-- Image -->
                            <Link :href="item.is_bundle ? route('bundles.show', item.slug) : route('shop.show', item.slug)" class="w-20 h-20 flex-shrink-0 border border-gray-100 rounded overflow-hidden p-2">
                                <img v-if="item.image" :src="'/' + item.image" class="w-full h-full object-contain" />
                                <div v-else class="w-full h-full bg-gray-50 flex items-center justify-center text-xl">🎮</div>
                            </Link>

                            <!-- Info -->
                            <div class="flex-1 min-w-0">
                                <Link :href="item.is_bundle ? route('bundles.show', item.slug) : route('shop.show', item.slug)" class="font-bold text-gray-900 uppercase hover:text-primary transition line-clamp-2">
                                    {{ item.name }}
                                </Link>
                                <div v-if="item.is_bundle" class="inline-block bg-purple-100 text-purple-700 text-[10px] px-1.5 py-0.5 rounded font-bold uppercase mt-1">Bundle</div>
                                <p class="text-gray-500 text-sm mt-1">{{ item.price.toLocaleString() }} DA</p>
                            </div>

                            <!-- Quantity -->
                            <div class="flex items-center border border-gray-200 rounded">
                                <button @click="cart.updateQuantity(item.id, item.quantity - 1)" class="px-3 py-1 hover:bg-gray-100 font-bold text-gray-600">-</button>
                                <span class="w-8 text-center font-bold text-sm">{{ item.quantity }}</span>
                                <button @click="cart.updateQuantity(item.id, item.quantity + 1)" class="px-3 py-1 hover:bg-gray-100 font-bold text-gray-600">+</button>
                            </div>

                            <!-- Remove -->
                            <button @click="cart.removeFromCart(item.id)" class="p-2 text-gray-400 hover:text-red-500 transition">
                                <Icon name="trash" className="w-5 h-5" />
                                <span class="sr-only">Supprimer</span>
                            </button>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="w-full lg:w-96">
                        <div class="bg-gray-50 p-6 rounded-lg sticky top-24">
                            <h2 class="font-bold uppercase text-lg mb-4">Résumé</h2>
                            
                            <div class="flex justify-between mb-2 text-gray-600">
                                <span>Sous-total</span>
                                <span>{{ cart.total.toLocaleString() }} DA</span>
                            </div>
                            <div class="flex justify-between mb-4 text-gray-600">
                                <span>Livraison</span>
                                <span class="text-xs italic">(Calculé à la commande)</span>
                            </div>

                            <div class="border-t border-gray-200 pt-4 flex justify-between items-center mb-6">
                                <span class="font-black text-xl uppercase">Total</span>
                                <span class="font-black text-xl text-primary drop-shadow-sm text-shadow">{{ cart.total.toLocaleString() }} DA</span>
                            </div>

                            <Link :href="route('checkout.create')" class="block text-center w-full py-4 bg-primary text-secondary font-black uppercase tracking-wider hover:bg-black hover:text-white transition shadow-lg shadow-yellow-400/20">
                                Passer la commande
                            </Link>
                            
                            <p class="text-center text-xs text-gray-400 mt-4">Taxes incluses. Livraison disponible sur 58 Wilayas.</p>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="bg-white p-12 rounded-lg shadow-sm text-center border border-gray-100">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                        <Icon name="cart" className="w-8 h-8" />
                    </div>
                    <p class="text-gray-500 mb-6 text-lg">Votre panier est vide pour le moment.</p>
                    <Link :href="route('shop.index')" class="inline-block px-8 py-3 bg-secondary text-white font-bold uppercase hover:bg-primary hover:text-secondary transition tracking-wide">
                        Commencer vos achats
                    </Link>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
<style scoped>
    .text-shadow {
        text-shadow: 1px 1px 0 rgba(0,0,0,0.1);
    }
</style>
