<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    products: Array,
    campaign: Object
});

const form = useForm({
    name: props.campaign?.name || '',
    discount_type: props.campaign?.discount_type || 'percentage',
    discount_value: props.campaign?.discount_value || '',
    starts_at: props.campaign?.starts_at?.slice(0, 16) || '',
    ends_at: props.campaign?.ends_at?.slice(0, 16) || '',
    product_ids: props.campaign?.products?.map(p => p.id) || [],
    is_active: props.campaign ? props.campaign.is_active : true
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

const toggleProduct = (productId) => {
    const index = form.product_ids.indexOf(productId);
    if (index > -1) {
        form.product_ids.splice(index, 1);
    } else {
        form.product_ids.push(productId);
    }
};

const submit = () => {
    if (props.campaign) {
        form.put(route('admin.discount-campaigns.update', props.campaign.id));
    } else {
        form.post(route('admin.discount-campaigns.store'));
    }
};
</script>

<template>
    <Head :title="campaign ? 'Modifier la Campagne' : 'Nouvelle Campagne'" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ campaign ? 'Modifier la Campagne' : 'Nouvelle Campagne' }}
                </h2>
                <Link :href="route('admin.discount-campaigns.index')" class="text-sm text-gray-600 hover:text-black hover:underline">
                    Retour
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">                        <h3 class="text-lg font-bold mb-4">Informations de la Campagne</h3>
                        
                        <!-- Name -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom de la Campagne</label>
                            <input v-model="form.name" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                        </div>

                        <!-- Discount Type & Value -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Type de Réduction</label>
                                <select v-model="form.discount_type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                    <option value="percentage">Pourcentage (%)</option>
                                    <option value="fixed">Montant Fixe (DA)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Valeur</label>
                                <input v-model="form.discount_value" type="number" step="0.01" min="0" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                            </div>
                        </div>

                        <!-- Date Range -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date de Début</label>
                                <input v-model="form.starts_at" type="datetime-local" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date de Fin</label>
                                <input v-model="form.ends_at" type="datetime-local" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                            </div>
                        </div>

                        <!-- Active Toggle (Edit only) -->
                        <div v-if="campaign" class="mb-4">
                            <label class="flex items-center">
                                <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring-primary">
                                <span class="ml-2 text-sm text-gray-700">Campagne Active</span>
                            </label>
                        </div>
                    </div>

                    <!-- Product Selection -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-bold mb-4">Sélection des Produits</h3>
                        
                        <!-- Search -->
                        <div class="mb-4">
                            <input v-model="searchQuery" type="text" placeholder="Rechercher un produit..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        </div>

                        <div class="text-sm text-gray-600 mb-4">
                            {{ form.product_ids.length }} produit(s) sélectionné(s)
                        </div>

                        <!-- Product Grid -->
                        <div class="max-h-96 overflow-y-auto border rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            <input type="checkbox" @change="form.product_ids = $event.target.checked ? products.map(p => p.id) : []" class="rounded border-gray-300">
                                        </th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Marque</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="product in filteredProducts" :key="product.id" @click="toggleProduct(product.id)" class="cursor-pointer hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" :checked="form.product_ids.includes(product.id)" @click.stop="toggleProduct(product.id)" class="rounded border-gray-300">
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ product.name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-500">{{ product.brand }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900">{{ product.price.toLocaleString() }} DA</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-end gap-4">
                        <Link :href="route('admin.discount-campaigns.index')" class="px-6 py-2 border border-gray-300 rounded font-bold uppercase text-sm hover:bg-gray-100 transition">
                            Annuler
                        </Link>
                        <button type="submit" :disabled="form.processing" class="px-6 py-2 bg-black text-white font-bold uppercase text-sm hover:bg-gray-800 transition rounded">
                            {{ campaign ? 'Mettre à jour' : 'Créer' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
