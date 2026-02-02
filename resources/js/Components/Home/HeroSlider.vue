<script setup>
import { Link } from '@inertiajs/vue3';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

defineProps({
    promotions: Array
});

const modules = [Navigation, Pagination, Autoplay];
</script>

<template>
    <div class="hero-slider relative w-full h-[300px] md:h-[400px] lg:h-[500px] bg-black group">
        
        <Swiper 
            v-if="promotions.length > 0"
            :modules="modules"
            :slides-per-view="1"
            :loop="true"
            :navigation="true"
            :pagination="{ clickable: true }"
            :autoplay="{ delay: 5000, disableOnInteraction: false }"
            class="h-full w-full"
        >
            <SwiperSlide v-for="promo in promotions" :key="promo.id" class="relative w-full h-full">
                
                <!-- Image Background -->
                <div class="absolute inset-0 w-full h-full">
                    <img v-if="promo.image_path" :src="promo.image_path" class="w-full h-full object-cover opacity-60" />
                    <div v-else class="w-full h-full bg-gray-800 opacity-60 flex items-center justify-center">
                        <span class="text-gray-600 text-6xl">📷</span>
                    </div>
                </div>

                <!-- Content Overlay -->
                <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-4 z-10">
                    <h2 class="text-primary text-4xl md:text-6xl font-black uppercase tracking-tighter mb-4 drop-shadow-lg transform transition duration-500 translate-y-0">
                        {{ promo.title }}
                    </h2>
                    <p class="text-white text-lg md:text-2xl font-bold uppercase tracking-widest mb-8 drop-shadow-md">
                        {{ promo.subtitle }}
                    </p>
                    <Link v-if="promo.link" :href="promo.link" class="px-8 py-3 bg-primary text-secondary font-black uppercase tracking-widest hover:bg-white transition duration-300 shadow-lg">
                        Voir l'offre
                    </Link>
                </div>
            </SwiperSlide>
        </Swiper>

        <!-- Fallback if no promotions -->
        <div v-else class="w-full h-full flex items-center justify-center bg-gray-900 text-white">
            <div class="text-center">
                <h2 class="text-4xl font-bold mb-4">Bienvenue sur KPC Solution</h2>
                <p>Aucune promotion active pour le moment.</p>
            </div>
        </div>
    </div>
</template>

<style>
/* Hero Slider Navigation Customization */
.hero-slider .swiper-button-next,
.hero-slider .swiper-button-prev {
    color: rgba(255, 255, 255, 0.7);
    width: auto;
    height: auto;
    background: transparent;
    border: none;
    transition: all 0.3s ease;
}

.hero-slider .swiper-button-next:hover,
.hero-slider .swiper-button-prev:hover {
    color: #E51923; /* Red text on hover */
    background: transparent;
    transform: scale(1.2);
}

.hero-slider .swiper-button-next:after,
.hero-slider .swiper-button-prev:after {
    font-size: 20px;
    font-weight: bold;
}

/* Dots */
.hero-slider .swiper-pagination-bullet {
    background: white;
    opacity: 0.5;
    width: 10px;
    height: 10px;
}

.hero-slider .swiper-pagination-bullet-active {
    background: #E51923;
    opacity: 1;
    width: 30px;
    border-radius: 5px;
}
</style>
