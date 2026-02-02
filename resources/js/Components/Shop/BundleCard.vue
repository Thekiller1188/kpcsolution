<script setup>
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted, computed } from 'vue';

const props = defineProps({
    bundle: Object
});

const currentImageIndex = ref(0);
const isTransitioning = ref(false);
let imageInterval = null;

const images = computed(() => {
    return props.bundle.products?.map(p => p.images?.[0]).filter(img => img) || [];
});

const nextSlide = () => {
    if (images.value.length <= 1 || isTransitioning.value) return;
    
    isTransitioning.value = true;
    
    // Total animation time is 600ms
    setTimeout(() => {
        currentImageIndex.value = (currentImageIndex.value + 1) % images.value.length;
        isTransitioning.value = false;
    }, 600);
};

onMounted(() => {
    if (images.value.length > 1) {
        imageInterval = setInterval(nextSlide, 3500); // Slightly slower for better UX
    }
});

onUnmounted(() => {
    if (imageInterval) {
        clearInterval(imageInterval);
    }
});
</script>

<template>
    <div class="group relative bg-white border border-gray-100 p-4 transition-all hover:border-gray-200 hover:shadow-lg overflow-hidden">
        <!-- Bundle Badge -->
        <div class="absolute top-2 left-2 bg-purple-500 text-white text-[10px] font-bold px-2 py-1 uppercase rounded-sm z-[30]">
            🎁 Bundle
        </div>

        <!-- Savings Badge -->
        <div v-if="bundle.savings_percentage > 0" class="absolute top-2 right-2 bg-green-500 text-white text-[10px] font-bold px-2 py-1 uppercase rounded-sm z-[30]">
            -{{ bundle.savings_percentage }}%
        </div>

        <!-- Card Stack Swipe Area -->
        <Link :href="`/bundles/${bundle.slug}`" class="block relative aspect-square mb-4">
            <div class="relative w-full h-full flex items-center justify-center p-4">
                
                <template v-if="images.length > 0">
                    <!-- 1. The EXITING Card (Old Top) - Only during transition -->
                    <div v-if="isTransitioning" 
                         class="absolute inset-0 bg-white border border-gray-200 rounded-lg shadow-md z-[25] card-exit-animation">
                        <img :src="'/' + images[currentImageIndex]" class="w-full h-full object-contain p-4" />
                    </div>

                    <!-- 2. The BOTTOM Card (Sliding to Middle) -->
                    <div v-if="images.length > 2" 
                         class="absolute inset-0 bg-white border border-gray-200 rounded-lg shadow-sm origin-bottom transition-all duration-500"
                         :class="[ isTransitioning ? 'card-middle z-[15]' : 'card-bottom z-[5]' ]">
                        <img :src="'/' + images[(currentImageIndex + 2) % images.length]" class="w-full h-full object-contain p-4" />
                    </div>

                    <!-- 3. The MIDDLE Card (Sliding to Top) -->
                    <div v-if="images.length > 1" 
                         class="absolute inset-0 bg-white border border-gray-200 rounded-lg shadow-sm origin-bottom transition-all duration-500"
                         :class="[ isTransitioning ? 'card-top shadow-md z-[20]' : 'card-middle z-[15]' ]">
                        <img :src="'/' + images[(currentImageIndex + 1) % images.length]" class="w-full h-full object-contain p-4" />
                    </div>

                    <!-- 4. The STABLE Top Card (Only visible when NOT transitioning) -->
                    <div v-if="!isTransitioning"
                         class="absolute inset-0 bg-white border border-gray-200 rounded-lg shadow-md z-[20]">
                        <img :src="'/' + images[currentImageIndex]" class="w-full h-full object-contain p-4 transition-transform duration-500 group-hover:scale-105" />
                    </div>
                </template>
                
                <div v-else class="w-full h-full bg-gray-50 flex items-center justify-center text-gray-200 text-6xl rounded-lg">
                    🎁
                </div>
            </div>
        </Link>
        
        <!-- Bundle Info -->
        <div class="text-left relative z-[28] bg-white">
            <p class="text-xs text-purple-600 font-bold uppercase mb-1">Bundle ({{ bundle.products?.length || 0 }} produits)</p>
            <Link :href="`/bundles/${bundle.slug}`" class="block text-sm font-bold text-gray-900 uppercase leading-tight mb-2 hover:text-primary transition line-clamp-2 min-h-[40px]">
                {{ bundle.name }}
            </Link>
            
            <!-- Price with Savings -->
            <div class="mb-2">
                <div class="flex items-baseline gap-2">
                    <span class="text-accent font-bold text-lg">{{ bundle.bundle_price.toLocaleString() }} DA</span>
                    <span class="text-gray-400 text-xs line-through font-medium">{{ bundle.original_total.toLocaleString() }} DA</span>
                </div>
                <div v-if="bundle.savings > 0" class="text-xs text-green-600 font-bold">
                    Économisez {{ bundle.savings.toLocaleString() }} DA !
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Base Positions */
.card-top {
    transform: translate3d(0, 0, 0) scale(1);
}

.card-middle {
    transform: translate3d(0, -8px, 0) scale(0.95);
}

.card-bottom {
    transform: translate3d(0, -16px, 0) scale(0.9);
}

/* Exit Animation */
.card-exit-animation {
    animation: swipe-exit 0.6s cubic-bezier(0.45, 0.05, 0.55, 0.95) forwards;
}

@keyframes swipe-exit {
    0% {
        transform: translate3d(0, 0, 0) rotate(0);
        opacity: 1;
    }
    100% {
        transform: translate3d(120%, -30%, 0) rotate(25deg);
        opacity: 0;
    }
}

.transition-all {
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>
