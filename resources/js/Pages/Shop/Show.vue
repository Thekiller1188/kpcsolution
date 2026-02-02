<script setup>
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { ref } from 'vue';
import { useCartStore } from '@/Stores/CartStore';
import StarRating from '@/Components/StarRating.vue';
import RatingInput from '@/Components/RatingInput.vue';
import WishlistButton from '@/Components/WishlistButton.vue';

const props = defineProps({
    product: Object,
    relatedProducts: Array,
    userRating: Number,
    inWishlist: Boolean
});

const cart = useCartStore();
const quantity = ref(1);
const activeImage = ref(0);

// Use product images or placeholders
const images = props.product.images || ['placeholder'];

const addToCart = () => {
    cart.addToCart(props.product, quantity.value);
    // Optional: Toast notification here
};
</script>

<template>
    <Head :title="product.name" />

    <GuestLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Breadcrumbs -->
            <nav class="text-sm text-gray-500 font-bold uppercase tracking-wide mb-8">
                <Link href="/" class="hover:text-primary transition">Accueil</Link>
                <span class="mx-2">/</span>
                <Link :href="`/shop/${product.category.slug}`" class="hover:text-primary transition">{{ product.category.name }}</Link>
                <span class="mx-2">/</span>
                <span class="text-black">{{ product.brand }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Left: Image Gallery -->
                <div class="flex flex-col-reverse md:flex-row gap-4">
                    <!-- Thumbnails -->
                    <div class="flex md:flex-col gap-4 overflow-x-auto md:overflow-visible">
                        <button v-for="(img, index) in images" :key="index" 
                            @click="activeImage = index"
                            class="w-20 h-20 border-2 rounded transition overflow-hidden"
                            :class="activeImage === index ? 'border-primary' : 'border-gray-100 hover:border-gray-300'"
                        >
                             <img :src="'/' + img" class="w-full h-full object-contain" />
                        </button>
                    </div>
                    
                    <!-- Main Image -->
                    <div class="flex-1 bg-white aspect-square md:aspect-auto md:h-[600px] flex items-center justify-center border border-gray-100 rounded-lg p-8">
                         <img :src="'/' + images[activeImage]" class="w-full h-full object-contain transition-all duration-300 transform hover:scale-105" />
                    </div>
                </div>

                <!-- Right: Product Info -->
                <div>
                     <span v-if="product.stock > 0" class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded font-bold uppercase mb-4">En Stock</span>
                     <span v-else class="inline-block bg-red-100 text-red-800 text-xs px-2 py-1 rounded font-bold uppercase mb-4">Rupture de Stock</span>
                     
                     <div class="flex items-start justify-between mb-2">
                         <h1 class="text-3xl md:text-5xl font-black uppercase text-secondary tracking-tight flex-1">{{ product.name }}</h1>
                         <WishlistButton v-if="$page.props.auth.user" :product-id="product.id" :initial-in-wishlist="inWishlist" />
                     </div>
                     <p class="text-sm text-gray-500 font-bold uppercase tracking-wider mb-6">Marque: <span class="text-black">{{ product.brand }}</span></p>
                     
                     <!-- Campaign Discount Price -->
                     <div v-if="product.has_active_discount" class="mb-8">
                         <div class="inline-block bg-red-500 text-white text-xs font-bold px-3 py-1 rounded mb-3">
                             🏷️ PROMO EN COURS
                         </div>
                         <div class="flex items-center gap-4">
                             <span class="text-5xl font-bold text-red-600">{{ product.final_price.toLocaleString() }} DA</span>
                             <span class="text-2xl text-gray-400 line-through font-medium">{{ product.price.toLocaleString() }} DA</span>
                         </div>
                         <p class="text-sm text-green-600 font-bold mt-2">
                             Économisez {{ (product.price - product.final_price).toLocaleString() }} DA !
                         </p>
                     </div>
                     <!-- Regular Price -->
                     <div v-else class="flex items-center gap-4 mb-8">
                         <span class="text-4xl font-bold text-accent">{{ product.price.toLocaleString() }} DA</span>
                         <span v-if="product.original_price" class="text-xl text-gray-400 line-through font-medium">{{ product.original_price.toLocaleString() }} DA</span>
                     </div>

                     <!-- Product Rating -->
                     <div class="mb-8">
                         <StarRating :rating="product.average_rating" :count="product.ratings_count" size="lg" />
                     </div>

                     <!-- Rating Input (if logged in) -->
                     <div v-if="$page.props.auth.user" class="mb-8">
                         <RatingInput :product-id="product.id" :user-rating="userRating || 0" />
                     </div>
                     <div v-else class="mb-8 bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm text-gray-600">
                         <Link :href="route('login')" class="font-bold text-primary hover:underline">Connectez-vous</Link> pour noter ce produit.
                     </div>

                     <!-- Actions -->
                     <div class="flex flex-col sm:flex-row gap-4 mb-8 border-t border-b border-gray-100 py-8">
                         <!-- Qty -->
                         <div class="flex items-center border border-gray-300 rounded w-32">
                             <button @click="quantity > 1 ? quantity-- : null" class="w-10 h-12 flex items-center justify-center hover:bg-gray-100 font-bold">-</button>
                             <input type="text" v-model="quantity" class="w-full h-12 text-center border-none focus:ring-0 font-bold" readonly>
                             <button @click="quantity++" class="w-10 h-12 flex items-center justify-center hover:bg-gray-100 font-bold">+</button>
                         </div>

                         <!-- Add Button -->
                         <button @click="addToCart" class="flex-1 bg-primary text-secondary h-12 flex items-center justify-center font-bold uppercase tracking-wider hover:bg-white hover:text-black border border-primary hover:border-black transition duration-300 shadow-xl shadow-yellow-400/20 active:scale-95 transform">
                             Ajouter au panier
                         </button>
                     </div>
                     
                     <div class="flex items-center gap-2 text-sm text-gray-500">
                         <span class="w-2 h-2 rounded-full bg-green-500"></span>
                         Livraison disponible sur 58 Wilayas
                     </div>
                 </div>
            </div>

            <!-- Product Description -->
            <div class="mt-12 bg-white border border-gray-100 rounded-lg p-8">
                <h2 class="text-2xl font-black uppercase text-secondary mb-6 border-b pb-3">Description du Produit</h2>
                <div class="prose prose-lg text-gray-700 max-w-none" v-html="product.description"></div>
            </div>

            <!-- Related Products Section -->
            <div v-if="relatedProducts && relatedProducts.length > 0" class="mt-16 border-t pt-12">
                <h2 class="text-2xl md:text-3xl font-black uppercase text-secondary mb-8">Vous Pourriez Aussi Aimer</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                    <Link v-for="relatedProduct in relatedProducts" :key="relatedProduct.id" 
                        :href="`/product/${relatedProduct.slug}`"
                        class="group bg-white border border-gray-100 rounded-lg overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1"
                    >
                        <div class="aspect-square bg-gray-50 flex items-center justify-center overflow-hidden">
                            <img v-if="relatedProduct.images && relatedProduct.images[0]" 
                                :src="'/' + relatedProduct.images[0]" 
                                :alt="relatedProduct.name"
                                class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-300"
                            >
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-sm md:text-base uppercase text-secondary line-clamp-2 mb-2">{{ relatedProduct.name }}</h3>
                            <p class="text-xs text-gray-500 font-bold uppercase mb-2">{{ relatedProduct.brand }}</p>
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-bold text-accent">{{ relatedProduct.price.toLocaleString() }} DA</span>
                                <span v-if="relatedProduct.original_price" class="text-sm text-gray-400 line-through">{{ relatedProduct.original_price.toLocaleString() }} DA</span>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
