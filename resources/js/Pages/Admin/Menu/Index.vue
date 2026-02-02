<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    categories: Array
});

const selectedCategories = ref(props.categories.filter(c => c.show_in_menu).map(c => c.id));

const form = useForm({
    category_ids: selectedCategories.value
});

const submit = () => {
    form.category_ids = selectedCategories.value;
    form.post(route('admin.menu.update'));
};
</script>

<template>
    <Head title="Gestion du Menu" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Gérer le Menu Principal
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">
                    
                    <div class="mb-6">
                        <h3 class="text-lg font-bold mb-2">Sélectionnez les catégories à afficher dans le menu</h3>
                        <p class="text-sm text-gray-600">
                            Cochez les catégories parentes que vous souhaitez voir apparaître dans le menu de navigation du site.
                            Seules les catégories parentes sont affichées ici.
                        </p>
                    </div>

                    <form @submit.prevent="submit">
                        
                        <div class="space-y-3 mb-6 max-h-96 overflow-y-auto p-4 bg-gray-50 rounded-lg">
                            <label 
                                v-for="category in categories" 
                                :key="category.id" 
                                class="flex items-center gap-4 p-4 border-2 rounded-lg cursor-pointer transition-all hover:bg-white"
                                :class="selectedCategories.includes(category.id) ? 'border-primary bg-white shadow-md' : 'border-gray-200'"
                            >
                                <input 
                                    type="checkbox" 
                                    :value="category.id" 
                                    v-model="selectedCategories" 
                                    class="rounded border-gray-300 text-primary h-5 w-5"
                                >
                                <div class="flex-1">
                                    <div class="font-bold uppercase text-base">{{ category.name }}</div>
                                    <div class="text-xs text-gray-500">{{ category.slug }}</div>
                                </div>
                                <div class="text-xs text-gray-400">
                                    {{ category.children_count || 0 }} sous-catégories
                                </div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t">
                            <div class="text-sm text-gray-600">
                                <span class="font-bold">{{ selectedCategories.length }}</span> catégorie(s) sélectionnée(s)
                            </div>
                            <button 
                                type="submit" 
                                :disabled="form.processing" 
                                class="px-6 py-3 bg-primary text-secondary font-bold uppercase hover:bg-black hover:text-white transition rounded shadow-lg"
                            >
                                {{ form.processing ? 'Sauvegarde...' : 'Enregistrer le Menu' }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </AdminLayout>
</template>
