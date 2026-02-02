<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    campaigns: Object
});

const getStatusBadge = (campaign) => {
    const now = new Date();
    const starts = new Date(campaign.starts_at);
    const ends = new Date(campaign.ends_at);
    
    if (!campaign.is_active || ends < now) {
        return { text: 'Expirée', class: 'bg-gray-100 text-gray-800' };
    } else if (starts > now) {
        return { text: 'Programmée', class: 'bg-blue-100 text-blue-800' };
    } else {
        return { text: 'Active', class: 'bg-green-100 text-green-800' };
    }
};

const formatDiscount = (campaign) => {
    if (campaign.discount_type === 'percentage') {
        return `${campaign.discount_value}%`;
    } else {
        return `${campaign.discount_value} DA`;
    }
};
</script>

<template>
    <Head title="Campagnes de Réduction" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Campagnes de Réduction
                </h2>
                <Link :href="route('admin.discount-campaigns.create')" class="px-4 py-2 bg-black text-white font-bold uppercase text-sm hover:bg-gray-800 transition rounded">
                    Nouvelle Campagne
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <table v-if="campaigns.data.length > 0" class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Réduction</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produits</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Début</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fin</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="campaign in campaigns.data" :key="campaign.id">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ campaign.name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ formatDiscount(campaign) }}</div>
                                        <div class="text-xs text-gray-500">{{ campaign.discount_type === 'percentage' ? 'Pourcentage' : 'Montant Fixe' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ campaign.products_count }} produit(s)
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ new Date(campaign.starts_at).toLocaleDateString('fr-FR') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ new Date(campaign.ends_at).toLocaleDateString('fr-FR') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="getStatusBadge(campaign).class" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                            {{ getStatusBadge(campaign).text }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <Link :href="route('admin.discount-campaigns.edit', campaign.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            Modifier
                                        </Link>
                                        <Link :href="route('admin.discount-campaigns.destroy', campaign.id)" method="delete" as="button" class="text-red-600 hover:text-red-900">
                                            Supprimer
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div v-else class="text-center py-12 text-gray-500">
                            <p class="mb-4">Aucune campagne de réduction.</p>
                            <Link :href="route('admin.discount-campaigns.create')" class="inline-block px-6 py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition rounded">
                                Créer une Campagne
                            </Link>
                        </div>

                        <!-- Pagination -->
                        <div v-if="campaigns.links && campaigns.links.length > 3" class="mt-6">
                            <div class="flex justify-center gap-2">
                                <Link v-for="link in campaigns.links" :key="link.label" :href="link.url" v-html="link.label"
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
