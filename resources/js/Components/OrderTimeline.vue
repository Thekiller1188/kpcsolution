<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
        validator: (value) => ['pending', 'processing', 'completed', 'cancelled'].includes(value)
    }
});

const steps = [
    { key: 'pending', label: 'En attente', icon: '📋' },
    { key: 'processing', label: 'En traitement', icon: '⚙️' },
    { key: 'completed', label: 'Livré', icon: '✅' },
];

const currentStepIndex = computed(() => {
    if (props.status === 'cancelled') return -1;
    return steps.findIndex(s => s.key === props.status);
});

const isCancelled = computed(() => props.status === 'cancelled');
</script>

<template>
    <div class="w-full">
        <!-- Cancelled State -->
        <div v-if="isCancelled" class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
            <div class="text-3xl mb-2">❌</div>
            <p class="font-bold text-red-800 uppercase">Commande Annulée</p>
        </div>

        <!-- Normal Progress Timeline -->
        <div v-else class="relative">
            <div class="flex justify-between items-center">
                <div v-for="(step, index) in steps" :key="step.key" class="flex-1 relative">
                    <!-- Step Circle -->
                    <div class="flex flex-col items-center">
                        <div 
                            class="w-12 h-12 rounded-full flex items-center justify-center text-xl transition-all duration-300 mb-2"
                            :class="index <= currentStepIndex 
                                ? 'bg-green-500 text-white shadow-lg scale-110' 
                                : 'bg-gray-200 text-gray-400'"
                        >
                            {{ step.icon }}
                        </div>
                        <p 
                            class="text-xs md:text-sm font-bold text-center"
                            :class="index <= currentStepIndex ? 'text-green-700' : 'text-gray-400'"
                        >
                            {{ step.label }}
                        </p>
                    </div>

                    <!-- Connector Line -->
                    <div 
                        v-if="index < steps.length - 1" 
                        class="absolute top-6 left-1/2 w-full h-1 -z-10"
                        :class="index < currentStepIndex ? 'bg-green-500' : 'bg-gray-200'"
                    ></div>
                </div>
            </div>
        </div>
    </div>
</template>
