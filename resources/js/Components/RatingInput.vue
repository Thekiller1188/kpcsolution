<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    productId: {
        type: Number,
        required: true
    },
    userRating: {
        type: Number,
        default: 0
    }
});

const hoveredStar = ref(0);
const selectedRating = ref(props.userRating);

const form = useForm({
    rating: props.userRating
});

const selectRating = (rating) => {
    selectedRating.value = rating;
    form.rating = rating;
    form.post(route('product.rate', props.productId), {
        preserveScroll: true,
        onSuccess: () => {
            // Optional: show toast notification
        }
    });
};
</script>

<template>
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
        <p class="text-sm font-bold uppercase text-gray-700 mb-3">Notez ce produit</p>
        <div class="flex items-center gap-2">
            <button 
                v-for="star in 5" 
                :key="star"
                @click="selectRating(star)"
                @mouseenter="hoveredStar = star"
                @mouseleave="hoveredStar = 0"
                class="text-3xl cursor-pointer transition-transform hover:scale-110"
                :disabled="form.processing"
            >
                <span 
                    :class="star <= (hoveredStar || selectedRating) ? 'text-yellow-400' : 'text-gray-300'"
                >
                    ★
                </span>
            </button>
        </div>
        <p v-if="selectedRating > 0" class="text-xs text-gray-500 mt-2">
            Votre note: {{ selectedRating }} / 5
        </p>
    </div>
</template>
