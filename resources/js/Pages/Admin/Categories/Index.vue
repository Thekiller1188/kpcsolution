<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';

const props = defineProps({
    categories: Object,
    filters: Object
});

const search = ref(props.filters?.search || '');
const expandedCategories = ref(new Set());

// Get only parent categories for display
const parentCategories = computed(() => {
    return props.categories.data.filter(cat => !cat.parent_id);
});

// Get children for a specific parent
const getChildren = (parentId) => {
    return props.categories.data.filter(cat => cat.parent_id === parentId);
};

const toggleExpand = (categoryId) => {
    if (expandedCategories.value.has(categoryId)) {
        expandedCategories.value.delete(categoryId);
    } else {
        expandedCategories.value.add(categoryId);
    }
};

watch(search, (value) => {
    router.get(route('admin.categories.index'), { search: value }, {
        preserveState: true,
        replace: true
    });
});

import ConfirmationModal from '@/Components/ConfirmationModal.vue';

const showModal = ref(false);
const itemToDelete = ref(null);
const modalConfig = ref({
    title: '',
    message: '',
    type: 'danger',
    confirmText: 'Supprimer'
});

const deleteCategory = (id, productCount) => {
    itemToDelete.value = id;
    
    if (productCount > 0) {
        modalConfig.value = {
            title: 'ATTENTION : Produits associés',
            message: `Cette sous-catégorie contient ${productCount} produits. \nSi vous continuez, TOUS ces produits seront supprimés définitivement. \n\nVoulez-vous vraiment continuer ?`,
            type: 'warning',
            confirmText: 'Supprimer Tout'
        };
    } else {
        modalConfig.value = {
            title: 'Supprimer la catégorie',
            message: 'Êtes-vous sûr de vouloir supprimer cette catégorie ?',
            type: 'danger',
            confirmText: 'Supprimer'
        };
    }
    
    showModal.value = true;
};

const confirmDelete = () => {
    if (itemToDelete.value) {
        router.delete(route('admin.categories.destroy', itemToDelete.value), {
            onFinish: () => {
                showModal.value = false;
                itemToDelete.value = null;
            }
        });
    }
};
</script>

<template>
    <Head title="Gestion des Catégories" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Catégories
                </h2>
                <div class="flex gap-3">
                    <Link :href="route('admin.menu.index')" class="bg-blue-600 text-white px-4 py-2 rounded font-bold uppercase hover:bg-blue-700 transition">
                        Gérer le Menu
                    </Link>
                    <Link :href="route('admin.categories.create')" class="bg-primary text-secondary px-4 py-2 rounded font-bold uppercase hover:bg-black hover:text-white transition">
                        Créer une catégorie
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <!-- Search Bar -->
                        <div class="mb-6">
                            <input 
                                v-model="search" 
                                type="text" 
                                placeholder="Rechercher par nom..." 
                                class="w-full md:w-96 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                            >
                        </div>
                        
                        <!-- Hierarchical Tree View -->
                        <div class="space-y-2">
                            <div v-for="parent in parentCategories" :key="parent.id" class="border rounded-lg overflow-hidden">
                                <!-- Parent Category Row -->
                                <div class="flex items-center bg-gray-50 hover:bg-gray-100 transition">
                                    <button 
                                        @click="toggleExpand(parent.id)"
                                        class="px-4 py-4 hover:bg-gray-200 transition"
                                        v-if="getChildren(parent.id).length > 0"
                                    >
                                        <svg 
                                            class="w-5 h-5 transition-transform"
                                            :class="{ 'rotate-90': expandedCategories.has(parent.id) }"
                                            fill="currentColor" 
                                            viewBox="0 0 20 20"
                                        >
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    <div v-else class="w-14"></div>
                                    
                                    <div class="flex-1 flex items-center justify-between py-4 pr-4">
                                        <div class="flex items-center gap-4">
                                            <span class="font-bold text-gray-900">#{{ parent.id }}</span>
                                            <span class="font-black uppercase">{{ parent.name }}</span>
                                            <span class="text-sm text-gray-500">{{ parent.slug }}</span>
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-bold">
                                                {{ getChildren(parent.id).length }} sous-catégories
                                            </span>
                                            <span class="px-2 py-1 bg-gray-200 rounded text-xs">
                                                {{ parent.products_count }} produits
                                            </span>
                                        </div>
                                        <div class="flex gap-2">
                                            <Link :href="route('admin.categories.edit', parent.id)" class="text-blue-600 hover:text-blue-900 font-bold uppercase text-sm transition">
                                                Modifier
                                            </Link>
                                            <button 
                                                @click="deleteCategory(parent.id, parent.products_count)" 
                                                class="text-red-600 hover:text-red-900 font-bold uppercase text-sm transition" 
                                                :disabled="getChildren(parent.id).length > 0"
                                                :class="{ 'opacity-50 cursor-not-allowed': getChildren(parent.id).length > 0 }"
                                            >
                                                Supprimer
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subcategories (Expandable) -->
                                <div v-if="expandedCategories.has(parent.id) && getChildren(parent.id).length > 0" class="bg-white border-t">
                                    <div v-for="child in getChildren(parent.id)" :key="child.id" class="flex items-center hover:bg-gray-50 transition border-b last:border-b-0">
                                        <div class="w-14"></div>
                                        <div class="flex-1 flex items-center justify-between py-3 pr-4 pl-8">
                                            <div class="flex items-center gap-4">
                                                <span class="text-gray-400">→</span>
                                                <span class="font-bold text-gray-600">#{{ child.id }}</span>
                                                <span class="font-bold uppercase text-gray-700">{{ child.name }}</span>
                                                <span class="text-sm text-gray-400">{{ child.slug }}</span>
                                                <span class="px-2 py-1 bg-gray-100 rounded text-xs">
                                                    {{ child.products_count }} produits
                                                </span>
                                            </div>
                                            <div class="flex gap-2">
                                                <Link :href="route('admin.categories.edit', child.id)" class="text-blue-600 hover:text-blue-900 font-bold uppercase text-xs transition">
                                                    Modifier
                                                </Link>
                                                <button 
                                                    @click="deleteCategory(child.id, child.products_count)" 
                                                    class="text-red-600 hover:text-red-900 font-bold uppercase text-xs transition"
                                                >
                                                    Supprimer
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                         <!-- Pagination -->
                         <div class="mt-6 flex gap-2 justify-center" v-if="categories.links.length > 3">
                            <Link v-for="(link, k) in categories.links" :key="k" 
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
            :title="modalConfig.title"
            :message="modalConfig.message"
            :type="modalConfig.type"
            :confirmText="modalConfig.confirmText"
            @close="showModal = false"
            @confirm="confirmDelete"
        />
    </AdminLayout>
</template>
