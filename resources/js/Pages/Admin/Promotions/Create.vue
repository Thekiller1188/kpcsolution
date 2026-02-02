<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const form = useForm({
    title: '',
    subtitle: '',
    type: 'homepage_banner',
    image: null,
    image_path: '',
    link: '',
    is_active: true
});

const handleFileChange = (e) => {
    form.image = e.target.files[0];
};

const submit = () => {
    form.post(route('admin.promotions.store'));
};
</script>

<template>
    <Head title="Create Promotion" />

    <AdminLayout>
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Créer une Promotion</h1>

            <div class="bg-white rounded-lg shadow p-6">
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Titre Principal</label>
                        <input v-model="form.title" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required />
                    </div>

                    <!-- Subtitle -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sous-titre (Optionnel)</label>
                        <input v-model="form.subtitle" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" />
                    </div>

                    <!-- Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Type d'affichage</label>
                        <select v-model="form.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                            <option value="homepage_banner">Bannière Milieu de Page (Noir)</option>
                            <option value="hero_slider">Slider Accueil (Haut)</option>
                        </select>
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Image de la Promotion</label>
                        <input @change="handleFileChange" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-secondary hover:file:bg-secondary hover:file:text-primary" />
                        <p class="text-xs text-gray-500 mt-1">Ou laissez vide et utilisez le champ ci-dessous.</p>
                    </div>

                    <!-- Image URL (Alternative) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ou URL Image</label>
                        <input v-model="form.image_path" type="text" placeholder="ex: /images/banner.jpg" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" />
                    </div>

                    <!-- Link -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Lien de redirection</label>
                        <input v-model="form.link" type="text" placeholder="ex: /shop/souris" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" />
                    </div>

                    <!-- Active -->
                    <div class="flex items-center">
                        <input v-model="form.is_active" type="checkbox" id="active" class="rounded border-gray-300 text-primary focus:ring-primary h-4 w-4" />
                        <label for="active" class="ml-2 block text-sm text-gray-900">Activer immédiatement</label>
                    </div>

                    <div class="flex justify-end gap-4">
                        <Link :href="route('admin.promotions.index')" class="px-4 py-2 text-gray-700 hover:text-gray-900">Annuler</Link>
                        <button type="submit" class="bg-primary text-secondary font-bold px-6 py-2 rounded shadow hover:bg-black hover:text-primary transition">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
