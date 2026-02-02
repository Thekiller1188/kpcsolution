<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import FilterSidebar from '@/Components/Shop/FilterSidebar.vue';
import ProductCard from '@/Components/Shop/ProductCard.vue';
import BundleCard from '@/Components/Shop/BundleCard.vue';
import { ref } from 'vue';
import Icon from '@/Components/Icon.vue';

defineProps({
    products: Array,
    categoryName: String,
    available_brands: Array,
    filters: Object,
    links: Array
});

const showFilters = ref(false);
</script>

<template>
    <Head title="Boutique" />

    <GuestLayout>
        <!-- Page Header -->
        <div class="bg-gray-50 py-12 mb-8 border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-black uppercase tracking-tight text-center">
                    {{ filters?.type === 'bundles' ? 'Nos Bundles' : (categoryName || 'Tous les produits') }}
                </h1>
                <div class="text-xs text-center text-gray-400 mt-2 uppercase font-bold tracking-widest">
                    Accueil / Boutique {{ (filters?.type === 'bundles' ? '/ Bundles' : (categoryName ? '/ ' + categoryName : '')) }}
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
            <div class="flex flex-col lg:flex-row gap-8">
                
                <!-- Sidebar -->
                <div class="lg:block" :class="{ 'hidden': !showFilters, 'block': showFilters }">
                    <FilterSidebar :filters="filters" :available_brands="available_brands" />
                </div>

                <!-- Main Content -->
                <div class="flex-1">
                    <!-- Toolbox -->
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                        <button @click="showFilters = !showFilters" class="lg:hidden w-full md:w-auto px-4 py-2 bg-gray-100 border border-gray-200 rounded font-bold uppercase text-sm flex items-center justify-center gap-2">
                             <span>🔄</span> Filtres
                        </button>
                        
                        <p class="text-sm text-gray-500 font-medium">{{ products.length }} items sur cette page</p>
                        
                        <div class="flex items-center gap-2 w-full md:w-auto">
                             <span class="text-sm font-bold uppercase hidden md:inline whitespace-nowrap">Trier par:</span>
                             <select :value="filters?.sort || 'newest'" 
                                     @change="router.get($page.url, { ...$page.props.filters, sort: $event.target.value }, { preserveState: true })" 
                                     class="border-gray-200 text-sm focus:ring-primary rounded py-1 px-3 w-full md:w-auto">
                                 <option value="newest">Nouveautés</option>
                                 <option value="price_asc">Prix croissant</option>
                                 <option value="price_desc">Prix décroissant</option>
                             </select>
                        </div>
                    </div>

                    <!-- Mixed Grid -->
                    <div v-if="products.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <template v-for="item in products" :key="item.is_bundle ? 'b-' + item.id : 'p-' + item.id">
                            <BundleCard v-if="item.is_bundle" :bundle="item" />
                            <ProductCard v-else :product="item" />
                        </template>
                    </div>
                    <div v-else class="py-24 text-center text-gray-400">
                        <p>Aucun résultat trouvé.</p>
                    </div>

                    <!-- Pagination -->
                    <div v-if="links && links.length > 3" class="mt-12 flex justify-center gap-2 flex-wrap">
                        <template v-for="(link, key) in links" :key="key">
                            <div v-if="link.url === null" class="w-10 h-10 flex items-center justify-center border border-gray-100 text-gray-300 font-bold" v-html="link.label" />
                            <Link v-else :href="link.url" 
                                class="w-10 h-10 flex items-center justify-center border font-bold transition"
                                :class="link.active ? 'border-black bg-black text-white' : 'border-gray-200 hover:border-black'"
                                v-html="link.label" 
                            />
                        </template>
                    </div>
                </div>

            </div>
        </div>
    </GuestLayout>
</template>
