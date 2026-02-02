<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    products: Array,
    bundle: Object
});

const form = useForm({
    name: props.bundle?.name || '',
    bundle_price: props.bundle?.bundle_price || '',
    description: props.bundle?.description || '',
    product_ids: props.bundle?.products?.map(p => p.id) || [],
    is_active: props.bundle ? props.bundle.is_active : true
});

const searchQuery = ref('');

const filteredProducts = computed(() => {
    if (!searchQuery.value) return props.products;
    const query = searchQuery.value.toLowerCase();
    return props.products.filter(p => 
        p.name.toLowerCase().includes(query) || 
        p.brand.toLowerCase().includes(query)
    );
});

const selectedProducts = computed(() => {
    return props.products.filter(p => form.product_ids.includes(p.id));
});

const originalTotal = computed(() => {
    return selectedProducts.value.reduce((sum, p) => sum + parseFloat(p.price), 0);
});

const savings = computed(() => {
    if (!form.bundle_price || originalTotal.value === 0) return 0;
    return originalTotal.value - parseFloat(form.bundle_price);
});

const savingsPercentage = computed(() => {
    if (originalTotal.value === 0) return 0;
    return ((savings.value / originalTotal.value) * 100).toFixed(1);
});

const toggleProduct = (productId) => {
    const index = form.product_ids.indexOf(productId);
    if (index > -1) {
        form.product_ids.splice(index, 1);
    } else {
        form.product_ids.push(productId);
    }
};

const submit = () => {
    if (props.bundle) {
        form.put(route('admin.bundles.update', props.bundle.id));
    } else {
        form.post(route('admin.bundles.store'));
    }
};
</script>

<template>
    <Head :title="bundle ? 'Modifier Bundle' : 'Nouveau Bundle'" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ bundle ? 'Modifier Bundle' : 'Nouveau Bundle' }}
                </h2>
                <Link :href="route('admin.bundles.index')" class="text-sm text-gray-600 hover:text-black hover:underline">
                    Retour
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Bundle Info -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold mb-4">Informations du Bundle</h3>
                        
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nom du Bundle</label>
                                <input v-model="form.name" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Prix du Bundle (DA)</label>
                                <input v-model="form.bundle_price" type="number" step="0.01" min="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description (Optionnel)</label>
                            <textarea v-model="form.description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"></textarea>
                        </div>

                        <div v-if="bundle" class="mb-4">
                            <label class="flex items-center">
                                <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring-primary">
                                <span class="ml-2 text-sm text-gray-700">Bundle Actif</span>
                            </label>
                        </div>

                        <!-- Savings Preview -->
                        <div v-if="form.product_ids.length >= 2 && form.bundle_price" class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <div class="text-xs text-gray-500 uppercase">Total Original</div>
                                    <div class="text-lg font-bold text-gray-700">{{ originalTotal.toLocaleString() }} DA</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 uppercase">Prix Bundle</div>
                                    <div class="text-lg font-bold text-primary">{{ parseFloat(form.bundle_price).toLocaleString() }} DA</div>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 uppercase">Économie</div>
                                    <div class="text-lg font-bold text-green-600">{{ savings.toLocaleString() }} DA ({{ savingsPercentage }}%)</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Selection -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold mb-4">Sélection des Produits (Min. 2)</h3>
                        
                        <div class="mb-4">
                            <input v-model="searchQuery" type="text" placeholder="Rechercher un produit..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        </div>

                        <div class="text-sm text-gray-600 mb-4">
                            {{ form.product_ids.length }} produit(s) sélectionné(s)
                            <span v-if="form.product_ids.length < 2" class="text-red-600 font-bold ml-2">⚠ Minimum 2 produits requis</span>
                        </div>

                        <div class="max-h-96 overflow-y-auto border rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            <input type="checkbox" @change="form.product_ids = $event.target.checked ? products.map(p => p.id) : []" class="rounded border-gray-300">
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Marque</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="product in filteredProducts" :key="product.id" @click="toggleProduct(product.id)" class="cursor-pointer hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" :checked="form.product_ids.includes(product.id)" @click.stop="toggleProduct(product.id)" class="rounded border-gray-300">
                                        </td>
                                        <td class="px-4 py-3">
                                            <img v-if="product.images && product.images[0]" :src="'/' + product.images[0]" class="w-12 h-12 object-contain">
                                            <div v-else class="w-12 h-12 bg-gray-100 flex items-center justify-center text-xl">🎮</div>
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ product.name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ product.brand }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ product.price.toLocaleString() }} DA</td>
                                        <td class="px-4 py-3 text-sm" :class="product.stock > 0 ? 'text-green-600' : 'text-red-600'">
                                            {{ product.stock }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end gap-4">
                        <Link :href="route('admin.bundles.index')" class="px-6 py-2 border border-gray-300 rounded font-bold uppercase text-sm hover:bg-gray-100 transition">
                            Annuler
                        </Link>
                        <button type="submit" :disabled="form.processing || form.product_ids.length < 2" class="px-6 py-2 bg-black text-white font-bold uppercase text-sm hover:bg-gray-800 transition rounded disabled:opacity-50 disabled:cursor-not-allowed">
                            {{ bundle ? 'Mettre à jour' : 'Créer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
