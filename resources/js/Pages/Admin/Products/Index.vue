<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';

const showModal = ref(false);
const itemToDelete = ref(null);

const props = defineProps({
    products: Object,
    filters: Object
});

const search = ref(props.filters?.search || '');

watch(search, (value) => {
    router.get(route('admin.products.index'), { search: value }, {
        preserveState: true,
        replace: true
    });
});

const deleteProduct = (id) => {
    itemToDelete.value = id;
    showModal.value = true;
};

const confirmDelete = () => {
    if (itemToDelete.value) {
        router.delete(route('admin.products.destroy', itemToDelete.value), {
            onFinish: () => {
                showModal.value = false;
                itemToDelete.value = null;
            }
        });
    }
};
</script>

<template>
    <Head title="Gestion des Produits" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Produits
                </h2>
                <Link :href="route('admin.products.create')" class="bg-primary text-secondary px-4 py-2 rounded font-bold uppercase hover:bg-black hover:text-white transition">
                    Créer un produit
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 overflow-x-auto">

                        <!-- Search Bar -->
                        <div class="mb-6">
                            <input 
                                v-model="search" 
                                type="text" 
                                placeholder="Rechercher par nom, marque ou catégorie..." 
                                class="w-full md:w-96 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                            >
                        </div>
                        
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 uppercase font-black text-xs text-secondary">
                                <tr>
                                    <th class="px-6 py-3 text-left tracking-wider">Image</th>
                                    <th class="px-6 py-3 text-left tracking-wider">Nom</th>
                                    <th class="px-6 py-3 text-left tracking-wider">Catégorie</th>
                                    <th class="px-6 py-3 text-left tracking-wider">Prix</th>
                                    <th class="px-6 py-3 text-left tracking-wider">Stock</th>
                                    <th class="px-6 py-3 text-right tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="product in products.data" :key="product.id" class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="w-12 h-12 bg-gray-50 rounded border flex items-center justify-center overflow-hidden">
                                             <img v-if="product.images && product.images[0]" :src="'/' + product.images[0]" class="w-full h-full object-cover" />
                                             <span v-else>📷</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-bold">{{ product.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ product.category ? product.category.name : '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-bold text-accent">{{ product.price.toLocaleString() }} DA</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium" :class="product.stock > 0 ? 'text-green-600' : 'text-red-600'">
                                        {{ product.stock }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <Link :href="route('admin.products.edit', product.id)" class="text-blue-600 hover:text-blue-900 font-bold uppercase transition">Modifier</Link>
                                        <button @click="deleteProduct(product.id)" class="text-red-600 hover:text-red-900 font-bold uppercase transition">Supprimer</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                         <!-- Pagination -->
                         <div class="mt-4 flex gap-2 justify-center" v-if="products.links.length > 3">
                            <Link v-for="(link, k) in products.links" :key="k" 
                                :href="link.url || '#'" 
                                v-html="link.label"
                                class="px-4 py-2 border rounded text-sm"
                                :class="{ 'bg-primary text-secondary font-bold': link.active, 'text-gray-500': !link.url }"
                            />
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <ConfirmationModal 
            :show="showModal"
            title="Supprimer le produit"
            message="Êtes-vous sûr de vouloir supprimer ce produit ? cette action est irréversible."
            @close="showModal = false"
            @confirm="confirmDelete"
        />
    </AdminLayout>
</template>
