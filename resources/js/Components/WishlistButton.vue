<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    productId: {
        type: Number,
        required: true
    },
    initialInWishlist: {
        type: Boolean,
        default: false
    }
});

const inWishlist = ref(props.initialInWishlist);
const processing = ref(false);

const toggleWishlist = async () => {
    if (processing.value) return;
    
    processing.value = true;

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        const response = await fetch(route('wishlist.toggle'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                product_id: props.productId
            })
        });

        if (response.ok) {
            const data = await response.json();
            inWishlist.value = data.in_wishlist;
        }
    } catch (error) {
        console.error('Wishlist toggle error:', error);
    } finally {
        processing.value = false;
    }
};
</script>

<template>
    <button 
        @click="toggleWishlist"
        :disabled="processing"
        class="p-2 rounded-full hover:bg-gray-100 transition-colors"
        :class="processing ? 'opacity-50 cursor-not-allowed' : ''"
        title="Ajouter aux favoris"
    >
        <svg 
            xmlns="http://www.w3.org/2000/svg" 
            class="w-10 h-10 transition-all"
            :class="inWishlist ? 'fill-red-500 text-red-500' : 'fill-none text-gray-400'"
            viewBox="0 0 24 24" 
            stroke="currentColor" 
            stroke-width="2"
        >
            <path 
                stroke-linecap="round" 
                stroke-linejoin="round" 
                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" 
            />
        </svg>
    </button>
</template>
