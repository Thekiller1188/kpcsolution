<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';

defineProps({
    categories: Array
});

const form = useForm({
    name: '',
    slug: '',
    category_id: '',
    brand: '',
    price: '',
    stock: '',
    description: '',
    images: [],
    is_featured: false,
    is_exclusive: false
});

const imagePreviews = ref([]);

// Auto-generate slug from name
watch(() => form.name, (newName) => {
    form.slug = newName
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
});

const handleFileChange = (e) => {
    const files = Array.from(e.target.files);
    
    // Append new files to existing form.images array
    form.images = [...form.images, ...files];
    
    // Append new previews
    const newPreviews = files.map(file => URL.createObjectURL(file));
    imagePreviews.value = [...imagePreviews.value, ...newPreviews];
    
    // Reset input so same file can be selected again if needed
    e.target.value = '';
};

const removeImage = (index) => {
    form.images.splice(index, 1);
    
    // Revoke URL to prevent memory leaks
    URL.revokeObjectURL(imagePreviews.value[index]);
    imagePreviews.value.splice(index, 1);
};

const submit = () => {
    form.post(route('admin.products.store'));
};
</script>

<template>
    <Head title="Nouveau Produit" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Créer un Produit
                </h2>
                <Link :href="route('admin.products.index')" class="text-sm text-gray-600 hover:text-black hover:underline">
                    Annuler
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-6" enctype="multipart/form-data">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Left Column -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nom du produit</label>
                                    <input v-model="form.name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Slug (URL) - Auto-généré</label>
                                    <input v-model="form.slug" type="text" class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm" readonly>
                                    <p class="text-xs text-gray-500 mt-1">Généré automatiquement depuis le nom du produit</p>
                                    <p v-if="form.errors.slug" class="text-red-500 text-xs mt-1">{{ form.errors.slug }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                                    <select v-model="form.category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                                        <option value="">Sélectionner</option>
                                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                                    </select>
                                    <p v-if="form.errors.category_id" class="text-red-500 text-xs mt-1">{{ form.errors.category_id }}</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Marque</label>
                                    <input v-model="form.brand" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                                </div>
                            </div>
                            
                            <!-- Right Column -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Prix (DA)</label>
                                    <input v-model="form.price" type="number" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                                </div>

                                <!-- Stock -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Stock</label>
                                    <input v-model="form.stock" type="number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                                </div>

                                 <div class="flex gap-4 pt-4">
                                    <label class="flex items-center gap-2">
                                        <input v-model="form.is_featured" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                                        <span class="text-sm text-gray-700">En Vedette ?</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input v-model="form.is_exclusive" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                                        <span class="text-sm text-gray-700">Exclusif ?</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <div class="mb-6">
                                <RichTextEditor v-model="form.description" />
                            </div>
                            <p v-if="form.errors.description" class="text-red-500 text-xs mt-1">{{ form.errors.description }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Images (Sélectionner plusieurs)</label>
                            <input @change="handleFileChange" type="file" multiple accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-secondary hover:file:bg-secondary hover:file:text-primary">
                            <p v-if="form.errors.images" class="text-red-500 text-xs mt-1">{{ form.errors.images }}</p>
                            
                            <!-- Image Previews -->
                            <div v-if="imagePreviews.length > 0" class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div v-for="(preview, index) in imagePreviews" :key="index" class="relative aspect-square border-2 border-gray-200 rounded-lg overflow-hidden group">
                                    <img :src="preview" class="w-full h-full object-cover" :alt="`Preview ${index + 1}`">
                                    <button type="button" @click="removeImage(index)" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition shadow-md font-bold">
                                        &times;
                                    </button>
                                    <div class="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-xs py-1 px-2 text-center pointer-events-none">
                                        Image {{ index + 1 }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Display all form errors -->
                        <div v-if="Object.keys(form.errors).length > 0" class="p-4 bg-red-50 border border-red-200 rounded">
                            <p class="font-bold text-red-700 mb-2">Erreurs de validation:</p>
                            <ul class="list-disc list-inside text-red-600 text-sm">
                                <li v-for="(error, field) in form.errors" :key="field">{{ field }}: {{ error }}</li>
                            </ul>
                        </div>

                        <div class="flex justify-end pt-4 border-t">
                            <button type="submit" :disabled="form.processing" class="px-6 py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition rounded shadow-lg">
                                {{ form.processing ? 'Création...' : 'Créer le produit' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
