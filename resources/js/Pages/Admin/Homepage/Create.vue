<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    promotions: Array,
    categories: Array,
    bundles: Array
});

// Filter to only show subcategories (categories with a parent)
const subCategories = computed(() => {
    return props.categories.filter(cat => cat.parent_id !== null);
});

const form = useForm({
    type: 'banner',
    title: '',
    promotion_id: null,
    config: {
        category_id: null,
        max_price: null,
        on_sale_only: false,
        product_limit: 4,
        brands: '',
        promotion_ids: [],
        bundle_ids: [],
        bundle_limit: 4, // For hero slider
        category_mode: 'all', // For category_grid: 'all' or 'custom'
        selected_category_ids: [] // For category_grid custom mode
    }
});

const submit = () => {
    form.post(route('admin.homepage.store'));
};

const sectionTypes = [
    { value: 'hero_slider', label: 'Hero Slider (Haut de page - affiche les promotions actives de type "hero_slider")' },
    { value: 'banner', label: 'Bannière Promotionnelle (Milieu de page - lien vers une promotion)' },
    { value: 'product_list', label: 'Liste de Produits' },
    { value: 'category_grid', label: 'Grille de Catégories' },
    { value: 'brand_ticker', label: 'Défilement de Marques' }
];
</script>

<template>
    <Head title="Nouvelle Section" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Créer une Section de Page d'Accueil
                </h2>
                <Link :href="route('admin.homepage.index')" class="text-sm text-gray-600 hover:text-black hover:underline">
                    Annuler
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type de Section</label>
                            <select v-model="form.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                                <option value="">-- Choisir un type --</option>
                                <option value="hero_slider">Hero Slider (Slider Principal)</option>
                                <option value="category_grid">Grille de Catégories</option>
                                <option value="product_list">Liste de Produits</option>
                                <option value="bundle_list">Liste de Bundles</option>
                                <option value="banner">Bannière Promotionnelle</option>
                                <option value="brand_ticker">Défilement de Marques</option>
                            </select>
                            <p v-if="form.errors.type" class="text-red-500 text-xs mt-1">{{ form.errors.type }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Titre (Optionnel)</label>
                            <input v-model="form.title" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                            <p class="text-xs text-gray-500 mt-1">Affiché au-dessus de la section si rempli.</p>
                        </div>

                        <!-- Banner Promotion -->
                        <div v-if="form.type === 'banner'">
                            <label class="block text-sm font-medium text-gray-700">Promotion Associée</label>
                            <select v-model="form.promotion_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                <option :value="null">-- Aucune promotion --</option>
                                <option v-for="promo in promotions" :key="promo.id" :value="promo.id">
                                    {{ promo.title }}
                                </option>
                            </select>
                        </div>

                        <!-- Hero Slider Multi-Promotions -->
                        <div v-if="form.type === 'hero_slider'" class="p-4 bg-gray-50 rounded">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Promotions du Slider (Hero_Slider uniquement)</label>
                            <div class="space-y-2 max-h-60 overflow-y-auto">
                                <label v-for="promo in promotions.filter(p => p.type === 'hero_slider')" :key="promo.id" class="flex items-start gap-3 p-3 border rounded hover:bg-white cursor-pointer">
                                    <input type="checkbox" :value="promo.id" v-model="form.config.promotion_ids" class="mt-1 rounded border-gray-300 text-primary">
                                    <div class="flex-1">
                                        <div class="font-bold text-sm">{{ promo.title }}</div>
                                        <div class="text-xs text-gray-500">{{ promo.subtitle }}</div>
                                    </div>
                                </label>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Seules les promotions de type "hero_slider" sont affichées.</p>
                        </div>

                        <!-- Product List Filters -->
                        <div v-if="form.type === 'product_list'" class="space-y-4 p-4 bg-gray-50 rounded">
                            <h4 class="font-bold">Filtres des Produits</h4>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                                <select v-model="form.config.category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option :value="null">-- Toutes les catégories --</option>
                                    <option v-for="cat in subCategories" :key="cat.id" :value="cat.id">
                                        {{ cat.name }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Prix Maximum (DA)</label>
                                <input v-model.number="form.config.max_price" type="number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Ex: 5000">
                            </div>

                            <div class="flex items-center">
                                <input v-model="form.config.on_sale_only" type="checkbox" id="on_sale" class="rounded border-gray-300 text-primary h-4 w-4">
                                <label for="on_sale" class="ml-2 text-sm">Uniquement les produits en promotion</label>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nombre de produits à afficher</label>
                                <input v-model.number="form.config.product_limit" type="number" min="1" max="12" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                        </div>

                        <!-- Brand Ticker Brands -->
                        <div v-if="form.type === 'brand_ticker'" class="p-4 bg-gray-50 rounded">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Marques (une par ligne)</label>
                            <textarea v-model="form.config.brands" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="LOGITECH
RAZER
CORSAIR
HYPERX"></textarea>
                            <p class="text-xs text-gray-500 mt-1">Entrez chaque nom de marque sur une nouvelle ligne.</p>
                        </div>

                        <!-- Bundle List Options -->
                        <div v-if="form.type === 'bundle_list'" class="space-y-4 p-4 bg-gray-50 rounded">
                            <h4 class="font-bold">Configuration des Bundles</h4>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Bundles à afficher (Laisser vide pour tous)</label>
                                <div class="space-y-2 max-h-60 overflow-y-auto border rounded p-3 bg-white">
                                    <label v-for="bundle in bundles" :key="bundle.id" class="flex items-start gap-3 p-2 border rounded hover:bg-gray-50 cursor-pointer">
                                        <input type="checkbox" :value="bundle.id" v-model="form.config.bundle_ids" class="mt-1 rounded border-gray-300 text-primary">
                                        <div class="flex-1">
                                            <div class="font-bold text-sm">{{ bundle.name }}</div>
                                            <div class="text-xs text-gray-500">{{ bundle.bundle_price.toLocaleString() }} DA</div>
                                        </div>
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">{{ form.config.bundle_ids.length }} bundle(s) sélectionné(s)</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de bundles à afficher</label>
                                <input v-model.number="form.config.bundle_limit" type="number" min="2" max="20" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="4">
                                <p class="text-xs text-gray-500 mt-1">Si aucun bundle sélectionné, affiche les X premiers bundles actifs</p>
                            </div>
                        </div>

                        <!-- Category Grid Options -->
                        <div v-if="form.type === 'category_grid'" class="p-4 bg-gray-50 rounded space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Mode d'affichage</label>
                                <select v-model="form.config.category_mode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="all">Toutes les catégories</option>
                                    <option value="custom">Sélection personnalisée</option>
                                </select>
                            </div>

                            <div v-if="form.config.category_mode === 'custom'" class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Catégories à afficher</label>
                                <div class="max-h-60 overflow-y-auto space-y-2">
                                    <label v-for="cat in subCategories" :key="cat.id" class="flex items-center gap-2 p-2 border rounded hover:bg-white cursor-pointer">
                                        <input type="checkbox" :value="cat.id" v-model="form.config.selected_category_ids" class="rounded border-gray-300 text-primary">
                                        <span class="text-sm font-bold text-gray-700">
                                            {{ cat.name }}
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t">
                            <button type="submit" :disabled="form.processing" class="px-6 py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition rounded shadow-lg">
                                {{ form.processing ? 'Création...' : 'Créer la Section' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
