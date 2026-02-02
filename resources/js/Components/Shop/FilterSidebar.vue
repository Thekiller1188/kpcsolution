<script setup>
import { ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

const props = defineProps(['filters', 'available_brands']);

// Initialize with current URL params or defaults
const minPrice = ref(props.filters?.min_price || '');
const maxPrice = ref(props.filters?.max_price || '');
const stockStatus = ref(props.filters?.stock_status || 'all');
const itemType = ref(props.filters?.type || 'all');

// Parse initial brands from comma-separated string
const initialBrands = props.filters?.brands ? props.filters.brands.split(',') : [];
const selectedBrands = ref(initialBrands);

const updateFilters = () => {
    // Convert array to comma-separated string or undefined if empty
    const brandsString = selectedBrands.value.length > 0 ? selectedBrands.value.join(',') : undefined;

    router.get(window.location.pathname, {
        min_price: minPrice.value || undefined,
        max_price: maxPrice.value || undefined,
        sort: props.filters?.sort || undefined,
        stock_status: stockStatus.value !== 'all' ? stockStatus.value : undefined,
        brands: brandsString,
        type: itemType.value !== 'all' ? itemType.value : undefined
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
};

watch([minPrice, maxPrice, stockStatus, selectedBrands, itemType], updateFilters, { deep: true });
</script>

<template>
    <div class="w-full lg:w-64 flex-shrink-0 pr-8 border-r border-gray-100">
        <!-- Filter: Type -->
        <div class="mb-8">
            <h3 class="font-bold uppercase text-sm mb-4">Type d'Article</h3>
            <div class="flex flex-col gap-2">
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="radio" value="all" v-model="itemType" class="rounded-full border-gray-300 text-primary focus:ring-primary">
                    <span class="text-sm text-gray-700 group-hover:text-primary transition font-bold uppercase">Tous</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="radio" value="products" v-model="itemType" class="rounded-full border-gray-300 text-primary focus:ring-primary">
                    <span class="text-sm text-gray-700 group-hover:text-primary transition font-bold uppercase">Produits</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="radio" value="bundles" v-model="itemType" class="rounded-full border-gray-300 text-primary focus:ring-primary">
                    <span class="text-sm text-gray-700 group-hover:text-primary transition font-bold uppercase text-primary">Bundles 🎁</span>
                </label>
            </div>
        </div>

        <!-- Filter: Availability -->
        <div class="mb-8">
            <h3 class="font-bold uppercase text-sm mb-4">Disponibilité</h3>
            <div class="flex items-center gap-2 mb-2">
                <input type="radio" id="all-stock" value="all" v-model="stockStatus" class="rounded-full border-gray-300 text-primary focus:ring-primary">
                <label for="all-stock" class="text-sm text-gray-700">Tous</label>
            </div>
            <div class="flex items-center gap-2 mb-2">
                <input type="radio" id="instock" value="in_stock" v-model="stockStatus" class="rounded-full border-gray-300 text-primary focus:ring-primary">
                <label for="instock" class="text-sm text-gray-700">En stock</label>
            </div>
            <div class="flex items-center gap-2">
                <input type="radio" id="outofstock" value="out_of_stock" v-model="stockStatus" class="rounded-full border-gray-300 text-primary focus:ring-primary">
                <label for="outofstock" class="text-sm text-gray-700 opacity-50">Rupture de stock</label>
            </div>
        </div>

        <!-- Filter: Price -->
        <div class="mb-8">
            <h3 class="font-bold uppercase text-sm mb-4">Prix (DA)</h3>
            <div class="flex items-center gap-2">
                <input type="number" v-model.lazy="minPrice" placeholder="Min" class="w-full text-sm border-gray-300 focus:border-primary focus:ring-primary rounded" />
                <span class="text-gray-400">-</span>
                <input type="number" v-model.lazy="maxPrice" placeholder="Max" class="w-full text-sm border-gray-300 focus:border-primary focus:ring-primary rounded" />
            </div>
        </div>

        <!-- Filter: Brand -->
        <div v-if="itemType !== 'bundles'" class="mb-8">
             <h3 class="font-bold uppercase text-sm mb-4">Marque</h3>
             <ul class="space-y-2 text-sm text-gray-700 max-h-60 overflow-y-auto">
                 <li v-for="brand in available_brands" :key="brand" class="flex items-center gap-2">
                     <input type="checkbox" :value="brand" v-model="selectedBrands" class="rounded border-gray-300 text-primary focus:ring-primary">
                     <span>{{ brand }}</span>
                 </li>
             </ul>
        </div>
    </div>
</template>
