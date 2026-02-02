<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/CartStore';
import { ref, computed } from 'vue';

const props = defineProps({
    bundle: Object
});

const cart = useCartStore();
const activeTab = ref(0);

const currentImageIndex = ref(0);
let imageInterval = null;

const images = computed(() => {
    return props.bundle.products?.map(p => p.images?.[0]).filter(img => img) || [];
});

// No auto-cycling, let users click thumbnails or images

const addBundleToCart = () => {
    // Add bundle as special cart item
    cart.addToCart({
        id: props.bundle.id,
        name: props.bundle.name,
        slug: props.bundle.slug,
        price: props.bundle.bundle_price,
        image: images.value[0],
        stock: props.bundle.available_stock,
        is_bundle: true
    });
};
</script>

<template>
    <Head :title="bundle.name" />

    <GuestLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Left: Image Gallery -->
                    <div class="flex flex-col-reverse md:flex-row gap-4">
                        <!-- Thumbnails -->
                        <div class="flex md:flex-col gap-4 overflow-x-auto md:overflow-visible pr-2">
                            <button v-for="(img, index) in images" :key="index" 
                                @click="currentImageIndex = index"
                                class="w-20 h-20 border-2 rounded transition overflow-hidden bg-white p-1 flex-shrink-0"
                                :class="currentImageIndex === index ? 'border-primary' : 'border-gray-100 hover:border-gray-200'"
                            >
                                 <img :src="'/' + img" class="w-full h-full object-contain" />
                            </button>
                        </div>
                        
                        <!-- Main Image -->
                        <div class="flex-1 aspect-square bg-gray-50 flex items-center justify-center overflow-hidden rounded-lg border border-gray-200">
                            <img v-if="images.length > 0" 
                                 :src="'/' + images[currentImageIndex]" 
                                 :key="currentImageIndex"
                                 class="w-full h-full object-contain p-8 transition-opacity duration-300" />
                            <div v-else class="text-gray-300 text-9xl">🎁</div>
                        </div>
                    </div>

                    <!-- Right: Bundle Info -->
                    <div>
                        <div class="inline-block px-3 py-1 bg-purple-100 text-purple-800 text-xs font-bold uppercase rounded mb-3">
                            🎁 Bundle - {{ bundle.products?.length || 0 }} Produits
                        </div>

                        <h1 class="text-3xl font-black uppercase mb-4">{{ bundle.name }}</h1>

                        <!-- Price -->
                        <div class="mb-6">
                            <div class="flex items-center gap-4 mb-2">
                                <span class="text-5xl font-bold text-accent">{{ bundle.bundle_price.toLocaleString() }} DA</span>
                                <span class="text-2xl text-gray-400 line-through">{{ bundle.original_total.toLocaleString() }} DA</span>
                            </div>
                            <div class="inline-block px-3 py-1 bg-green-100 text-green-800 font-bold text-sm rounded">
                                Économisez {{ bundle.savings.toLocaleString() }} DA ({{ bundle.savings_percentage }}%)
                            </div>
                        </div>

                        <!-- Bundle Description -->
                        <div v-if="bundle.description" class="mb-6 text-gray-700">
                            {{ bundle.description }}
                        </div>

                        <!-- Products Included -->
                        <div class="mb-6">
                            <h3 class="text-lg font-bold mb-3">Ce bundle contient:</h3>
                            <div class="space-y-2">
                                <div v-for="product in bundle.products" :key="product.id" class="flex items-center gap-3 p-2 bg-gray-50 rounded">
                                    <img v-if="product.images && product.images[0]" :src="'/' + product.images[0]" class="w-12 h-12 object-contain">
                                    <div class="text-gray-400 text-2xl" v-else>🎮</div>
                                    <div class="flex-1">
                                        <div class="font-bold text-sm">{{ product.name }}</div>
                                        <div class="text-xs text-gray-500">{{ product.price.toLocaleString() }} DA</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Add to Cart -->

                        <!-- Add to Cart -->
                        <button @click="addBundleToCart" 
                                :disabled="bundle.available_stock === 0"
                                class="w-full bg-primary text-secondary py-4 px-6 font-bold uppercase text-lg hover:bg-primary/90 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            Ajouter au Panier
                        </button>
                    </div>
                </div>

                <!-- Tabbed Product Descriptions -->
                <div class="mt-12">
                    <h2 class="text-2xl font-bold mb-6">Descriptions des Produits</h2>
                    
                    <!-- Tabs -->
                    <div class="border-b border-gray-200 mb-4">
                        <div class="flex gap-2 overflow-x-auto">
                            <button v-for="(product, index) in bundle.products" :key="product.id"
                                    @click="activeTab = index"
                                    class="px-6 py-3 font-bold uppercase text-sm whitespace-nowrap transition border-b-2"
                                    :class="activeTab === index 
                                        ? 'border-primary text-primary' 
                                        : 'border-transparent text-gray-500 hover:text-gray-700'">
                                {{ product.name }}
                            </button>
                        </div>
                    </div>

                    <!-- Tab Content -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div v-for="(product, index) in bundle.products" :key="product.id" v-show="activeTab === index">
                            <div class="flex items-start gap-6 mb-6">
                                <img v-if="product.images && product.images[0]" :src="'/' + product.images[0]" class="w-32 h-32 object-contain border rounded">
                                <div>
                                    <h3 class="text-xl font-bold mb-2">{{ product.name }}</h3>
                                    <div class="text-sm text-gray-600 mb-2">
                                        <span class="font-bold">Marque:</span> {{ product.brand }}
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        <span class="font-bold">Prix individuel:</span> {{ product.price.toLocaleString() }} DA
                                    </div>
                                </div>
                            </div>
                            
                            <div class="prose max-w-none">
                                <h4 class="font-bold mb-2">Description du Produit</h4>
                                <div class="text-gray-700 description-content" v-html="product.description || 'Aucune description disponible.'"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
