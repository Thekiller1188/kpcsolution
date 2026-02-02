<script setup>
import { computed } from 'vue';

const props = defineProps({
    rating: {
        type: Number,
        default: 0
    },
    count: {
        type: Number,
        default: 0
    },
    size: {
        type: String,
        default: 'md', // sm, md, lg
        validator: (value) => ['sm', 'md', 'lg'].includes(value)
    }
});

const sizeClasses = {
    sm: 'text-sm',
    md: 'text-base',
    lg: 'text-xl'
};

const displayRating = computed(() => {
    return props.rating > 0 ? props.rating.toFixed(1) : '0.0';
});
</script>

<template>
    <div class="flex items-center gap-2">
        <div class="flex items-center">
            <span v-for="star in 5" :key="star" :class="sizeClasses[size]">
                <span v-if="star <= Math.round(rating)" class="text-yellow-400">★</span>
                <span v-else class="text-gray-300">★</span>
            </span>
        </div>
        <span :class="sizeClasses[size]" class="font-bold text-gray-700">
            {{ displayRating }}
        </span>
        <span v-if="count > 0" :class="sizeClasses[size]" class="text-gray-400">
            ({{ count }})
        </span>
    </div>
</template>
