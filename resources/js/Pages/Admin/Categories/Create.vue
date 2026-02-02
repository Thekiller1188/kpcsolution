<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    parentCategories: Array
});

const form = useForm({
    name: '',
    slug: '',
    parent_id: null,
    show_in_menu: true,
    image: null,
    image_path: ''
});

const handleFileChange = (e) => {
    form.image = e.target.files[0];
};

const submit = () => {
    form.post(route('admin.categories.store'));
};
</script>

<template>
    <Head title="Nouvelle Catégorie" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Créer une Catégorie
                </h2>
                <Link :href="route('admin.categories.index')" class="text-sm text-gray-600 hover:text-black hover:underline">
                    Annuler
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom de la catégorie</label>
                            <input v-model="form.name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                            <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Slug (URL)</label>
                            <input v-model="form.slug" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                            <p v-if="form.errors.slug" class="text-red-500 text-xs mt-1">{{ form.errors.slug }}</p>
                            <p class="text-xs text-gray-500 mt-1">Exemple: souris-gaming</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Catégorie Parente (optionnel)</label>
                            <select v-model="form.parent_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                <option :value="null">Aucune (Catégorie principale)</option>
                                <option v-for="cat in parentCategories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <p v-if="form.errors.parent_id" class="text-red-500 text-xs mt-1">{{ form.errors.parent_id }}</p>
                            <p class="text-xs text-gray-500 mt-1">Laisser vide pour créer une catégorie principale</p>
                        </div>



                        <div>
                            <label class="block text-sm font-medium text-gray-700">Image de la Catégorie</label>
                            <input @change="handleFileChange" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-secondary hover:file:bg-secondary hover:file:text-primary">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ou Chemin de l'image</label>
                            <input v-model="form.image_path" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                            <p class="text-xs text-gray-500 mt-1">Exemple: products/category-souris.png</p>
                        </div>

                        <div class="flex justify-end pt-4 border-t">
                            <button type="submit" :disabled="form.processing" class="px-6 py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition rounded shadow-lg">
                                {{ form.processing ? 'Création...' : 'Créer' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
