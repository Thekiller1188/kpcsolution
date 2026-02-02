<script setup>
import { Link } from '@inertiajs/vue3';
import ProductCard from '@/Components/Shop/ProductCard.vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

defineProps({
    products: Array
});

const modules = [Navigation, Pagination, Autoplay];
</script>

<template>
    <div class="product-carousel relative px-4 sm:px-12">
        <Swiper
            :modules="modules"
            :slides-per-view="1"
            :space-between="20"
            :navigation="true"
            :pagination="{ clickable: true, dynamicBullets: true }"
            :autoplay="{ delay: 5000, disableOnInteraction: false }"
            :breakpoints="{
                '640': {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                '768': {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
                '1024': {
                    slidesPerView: 4,
                    spaceBetween: 30,
                },
            }"
            class="pb-16" 
        >
            <SwiperSlide v-for="product in products" :key="product.id" class="h-auto">
                <ProductCard :product="product" class="h-full" />
            </SwiperSlide>
        </Swiper>
    </div>
</template>

<style>
/* Custom Navigation styling */
.product-carousel .swiper-button-next,
.product-carousel .swiper-button-prev {
    color: #000;
    width: 24px; /* Even smaller button */
    height: 24px;
    background: white;
    border-radius: 50%;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
    margin-top: -12px;
}

/* Position arrows closer (inside) */
.product-carousel .swiper-button-prev {
    left: 8px; 
}
.product-carousel .swiper-button-next {
    right: 8px;
}

.product-carousel .swiper-button-next:after,
.product-carousel .swiper-button-prev:after {
    font-size: 10px; /* Smaller icon */
    font-weight: bold;
}

.product-carousel .swiper-button-next:hover,
.product-carousel .swiper-button-prev:hover {
    background: #E51923; /* Red hover */
    color: white;
    transform: scale(1.1);
}

.product-carousel .swiper-pagination {
    bottom: 0px !important; /* Move dots up to be visible inside padding */
}

.product-carousel .swiper-pagination-bullet {
    background: #ccc;
    opacity: 1;
}

.product-carousel .swiper-pagination-bullet-active {
    background: #E51923; /* Red active dot */
    width: 24px;
    border-radius: 4px;
}
</style>
