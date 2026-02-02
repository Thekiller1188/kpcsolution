<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        class="border-2 border-gray-300 bg-gray-50 rounded-lg h-12 px-4 font-bold text-secondary focus:border-primary focus:ring-0 transition-all duration-300 placeholder:text-gray-300 placeholder:font-medium"
        v-model="model"
        ref="input"
    />
</template>
