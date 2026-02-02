<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';

const showModal = ref(false);
const itemToDelete = ref(null);

const props = defineProps({
    sections: Array,
    availablePromotions: Array
});

const draggedIndex = ref(null);

const toggleActive = (section) => {
    router.post(route('admin.homepage.toggle', section.id), {}, { preserveScroll: true });
};

const deleteSection = (id) => {
    itemToDelete.value = id;
    showModal.value = true;
};

const confirmDelete = () => {
    if (itemToDelete.value) {
        router.delete(route('admin.homepage.destroy', itemToDelete.value), {
            onFinish: () => {
                showModal.value = false;
                itemToDelete.value = null;
            }
        });
    }
};

const onDragStart = (index) => {
    draggedIndex.value = index;
};

const onDragOver = (e) => {
    e.preventDefault();
};

const onDrop = (dropIndex) => {
    if (draggedIndex.value === null || draggedIndex.value === dropIndex) return;
    
    const newSections = [...props.sections];
    const draggedItem = newSections[draggedIndex.value];
    
    // Remove from old position
    newSections.splice(draggedIndex.value, 1);
    // Insert at new position
    newSections.splice(dropIndex, 0, draggedItem);
    
    // Save order
    router.post(route('admin.homepage.reorder'), {
        sections: newSections.map(s => ({ id: s.id }))
    }, { preserveScroll: true });
    
    draggedIndex.value = null;
};

const sectionTypeLabels = {
    'hero_slider': 'Hero Slider',
    'banner': 'Bannière',
    'product_list': 'Liste Produits',
    'category_grid': 'Grille Catégories',
    'brand_ticker': 'Marques'
};
</script>

<template>
    <Head title="Gestion Page d'Accueil" />

    <AdminLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-3xl font-black uppercase">Page d'Accueil</h1>
                    <Link :href="route('admin.homepage.create')" class="bg-primary text-secondary px-4 py-2 rounded font-bold uppercase hover:bg-black hover:text-white transition">
                        Ajouter une Section
                    </Link>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <p class="mb-4 text-gray-600">Faites glisser-déposer les sections pour réorganiser la page d'accueil.</p>

                        <ul class="space-y-4">
                            <li v-for="(section, index) in sections" :key="section.id" 
                                draggable="true"
                                @dragstart="onDragStart(index)"
                                @dragover="onDragOver"
                                @drop="onDrop(index)"
                                class="flex items-center justify-between p-4 border rounded-lg transition hover:bg-gray-50 cursor-move"
                                :class="{ 'opacity-50': !section.is_active, 'bg-blue-50': draggedIndex === index }"
                            >
                                <div class="flex items-center gap-4">
                                    <div class="text-2xl opacity-30">☰</div>
                                    <div>
                                        <h3 class="font-bold uppercase text-lg">{{ section.title || sectionTypeLabels[section.type] || section.type }}</h3>
                                        <span class="text-xs font-mono bg-gray-100 px-2 py-1 rounded text-gray-500">{{ section.type }}</span>
                                        <p v-if="section.promotion" class="text-xs text-gray-600 mt-1">
                                            📌 Promo: {{ section.promotion.title }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <Link :href="route('admin.homepage.edit', section.id)" class="text-sm font-bold uppercase text-blue-600 hover:text-blue-900">
                                        Modifier
                                    </Link>
                                    <button @click="toggleActive(section)" 
                                        class="font-bold text-sm uppercase px-3 py-1 rounded transition"
                                        :class="section.is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200'"
                                    >
                                        {{ section.is_active ? 'Actif' : 'Inactif' }}
                                    </button>
                                    <button @click="deleteSection(section.id)" class="text-sm font-bold uppercase text-red-600 hover:text-red-900">
                                        Supprimer
                                    </button>
                                </div>
                            </li>
                        </ul>

                        <p v-if="!sections || sections.length === 0" class="text-center text-gray-500 py-8">
                            Aucune section. Commencez par en ajouter une.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    
        <ConfirmationModal 
            :show="showModal"
            title="Supprimer la section"
            message="Êtes-vous sûr de vouloir supprimer cette section de la page d'accueil ?"
            @close="showModal = false"
            @confirm="confirmDelete"
        />
    </AdminLayout>
</template>
