<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';
import { ref, watch } from 'vue';

const showModal = ref(false);
const itemToDelete = ref(null);

const props = defineProps({
    promotions: Array,
    filters: Object
});

const search = ref(props.filters?.search || '');

watch(search, (value) => {
    router.get(route('admin.promotions.index'), { search: value }, {
        preserveState: true,
        replace: true
    });
});

const form = useForm({});

const deletePromo = (id) => {
    itemToDelete.value = id;
    showModal.value = true;
};

const confirmDelete = () => {
    if (itemToDelete.value) {
        form.delete(route('admin.promotions.destroy', itemToDelete.value), {
            onFinish: () => {
                showModal.value = false;
                itemToDelete.value = null;
            }
        });
    }
};
</script>

<template>
    <Head title="Admin Promotions" />

    <AdminLayout>
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Gérer les Promotions</h1>
            <Link :href="route('admin.promotions.create')" class="bg-primary text-secondary px-6 py-2 rounded font-bold uppercase shadow hover:bg-black hover:text-primary transition">
                + Nouvelle Promo
            </Link>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden p-6">
            <!-- Search Bar -->
            <div class="mb-6">
                <input 
                    v-model="search" 
                    type="text" 
                    placeholder="Rechercher par titre ou sous-titre..." 
                    class="w-full md:w-96 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                >
            </div>

            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="promo in promotions" :key="promo.id">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900">{{ promo.title }}</div>
                            <div class="text-xs text-gray-500">{{ promo.subtitle }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ promo.type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span v-if="promo.is_active" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Actif
                            </span>
                            <span v-else class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Inactif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <Link :href="route('admin.promotions.edit', promo.id)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</Link>
                            <button @click="deletePromo(promo.id)" class="text-red-600 hover:text-red-900">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <ConfirmationModal 
            :show="showModal"
            title="Supprimer la promotion"
            message="Êtes-vous sûr de vouloir supprimer cette promotion ?"
            @close="showModal = false"
            @confirm="confirmDelete"
        />
    </AdminLayout>
</template>
