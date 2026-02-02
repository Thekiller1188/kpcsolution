<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    bundles: Object
});
</script>

<template>
    <Head title="Bundles" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Bundles Produits
                </h2>
                <Link :href="route('admin.bundles.create')" class="px-4 py-2 bg-black text-white font-bold uppercase text-sm hover:bg-gray-800 transition rounded">
                    Nouveau Bundle
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <table v-if="bundles.data.length > 0" class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produits</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix Bundle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Original</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Économie</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="bundle in bundles.data" :key="bundle.id">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ bundle.name }}</div>
                                        <div class="text-xs text-gray-500">{{ bundle.slug }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ bundle.products_count }} produit(s)
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ bundle.bundle_price.toLocaleString() }} DA</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 line-through">{{ bundle.original_total.toLocaleString() }} DA</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-green-600">{{ bundle.savings.toLocaleString() }} DA</div>
                                        <div class="text-xs text-gray-500">{{ bundle.savings_percentage }}%</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span v-if="bundle.is_active" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Actif
                                        </span>
                                        <span v-else class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Inactif
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <Link :href="route('admin.bundles.edit', bundle.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            Modifier
                                        </Link>
                                        <Link :href="route('admin.bundles.destroy', bundle.id)" method="delete" as="button" class="text-red-600 hover:text-red-900">
                                            Supprimer
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div v-else class="text-center py-12 text-gray-500">
                            <p class="mb-4">Aucun bundle créé.</p>
                            <Link :href="route('admin.bundles.create')" class="inline-block px-6 py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition rounded">
                                Créer un Bundle
                            </Link>
                        </div>

                        <!-- Pagination -->
                        <div v-if="bundles.links && bundles.links.length > 3" class="mt-6">
                            <div class="flex justify-center gap-2">
                                <Link v-for="link in bundles.links" :key="link.label" :href="link.url" v-html="link.label"
                                    class="px-3 py-1 border rounded"
                                    :class="link.active ? 'bg-black text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
