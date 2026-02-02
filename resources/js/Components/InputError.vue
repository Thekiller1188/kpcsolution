<script setup>
defineProps({
    message: {
        type: String,
    },
});
</script>

<template>
    <div v-show="message">
        <p class="text-xs font-bold text-red-600 uppercase tracking-tight">
            {{ message }}
        </p>
    </div>
</template>
