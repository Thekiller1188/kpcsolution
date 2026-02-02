<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import { useCartStore } from '@/Stores/CartStore';
import { ref, watch, nextTick, onMounted, onUnmounted, computed } from 'vue';

defineProps({
    categories: {
        type: Array,
        default: () => []
    }
});

const cart = useCartStore();
const page = usePage();
const showUserMenu = ref(false);
const showSearch = ref(false);
const showMobileMenu = ref(false);
const showCategoriesMenu = ref(false);
const searchQuery = ref('');
const searchInput = ref(null);
const isScrolled = ref(false);

const isHome = computed(() => page.url === '/');

const handleScroll = () => {
    isScrolled.value = window.scrollY > 50;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

// Focus search input when dropdown opens
watch(showSearch, async (newVal) => {
    if (newVal) {
        await nextTick();
        searchInput.value?.focus();
    }
});

const performSearch = () => {
    if (searchQuery.value.trim()) {
        router.get(route('shop.index'), { search: searchQuery.value });
        showSearch.value = false;
        searchQuery.value = '';
    }
};
</script>

<template>
    <!-- Top Announcement Bar (Not Sticky) -->
    <div class="bg-primary text-secondary text-center text-xs font-bold py-1 uppercase tracking-wider relative z-[110]">
        LIVRAISON 58 WILAYAS — PAYEMENT À LA LIVRAISON !!
    </div>

    <!-- Main Header (Sticky) -->
    <header 
        class="w-full font-sans sticky top-0 z-[100] transition-all duration-300"
        :class="{
            '-mb-20': isHome, 
            'bg-transparent shadow-none': isHome && !isScrolled, 
            'bg-secondary shadow-md': !isHome || isScrolled
        }"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Logo & Mobile Menu -->
                <div class="flex items-center gap-4">
                    <button @click="showMobileMenu = !showMobileMenu" class="lg:hidden text-white">
                        <Icon name="menu" className="w-6 h-6" />
                    </button>
                    <Link href="/" class="flex-shrink-0 flex items-center gap-2">
                        <img src="/logo.png" alt="KPC Solution" class="h-12 w-auto">
                    </Link>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-8 text-white">
                    <!-- Categories Mega Menu -->
                    <div class="relative group">
                        <button class="font-bold uppercase text-sm hover:text-primary transition flex items-center gap-1 py-6">
                            Catégories
                            <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <!-- Mega Menu Dropdown -->
                        <div class="absolute left-0 top-full pt-0 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 ease-in-out z-50">
                            <div class="bg-white text-black shadow-2xl rounded-lg p-8 min-w-[700px] border-t-4 border-primary">
                                <div class="grid grid-cols-2 gap-8">
                                    <div v-for="category in categories.filter(c => !c.parent_id)" :key="category.id" class="space-y-2">
                                        <Link 
                                            :href="route('shop.category', category.slug)" 
                                            class="block font-black uppercase text-base mb-3 hover:text-primary transition-colors pb-2 border-b border-gray-200"
                                        >
                                            {{ category.name }}
                                        </Link>
                                        <div v-if="category.children && category.children.length > 0" class="space-y-2 pl-4">
                                            <Link 
                                                v-for="subcategory in category.children"
                                                :key="subcategory.id"
                                                :href="route('shop.category', subcategory.slug)"
                                                class="block text-sm text-gray-600 hover:text-primary hover:translate-x-1 transition-all uppercase font-medium"
                                            >
                                                → {{ subcategory.name }}
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <Link :href="route('shop.index')" class="font-bold uppercase text-sm hover:text-primary transition text-white">
                        Boutique
                    </Link>
                    <Link :href="route('shop.index', { sort: 'newest' })" class="font-bold uppercase text-sm hover:text-primary transition text-white">
                        Nouveautés
                    </Link>
                    <Link :href="route('shop.index', { type: 'bundles' })" class="font-bold uppercase text-sm text-primary hover:text-white transition">
                        Bundles 🎁
                    </Link>
                </nav>

                <!-- Utility Icons -->
                <div class="flex items-center gap-6 text-white">
                    <!-- Search -->
                    <div class="relative">
                        <button @click="showSearch = !showSearch" class="hover:text-primary transition">
                            <Icon name="search" className="w-6 h-6" />
                        </button>
                        
                        <!-- Search Dropdown -->
                        <div v-show="showSearch" @click.stop class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg p-4 z-50 border border-gray-200">
                            <form @submit.prevent="performSearch" class="flex gap-2">
                                <input 
                                    v-model="searchQuery" 
                                    type="text" 
                                    placeholder="Rechercher des produits..." 
                                    class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary text-sm text-gray-900"
                                    ref="searchInput"
                                >
                                <button type="submit" class="px-4 py-2 bg-primary text-secondary font-bold rounded hover:bg-black hover:text-white transition">
                                    OK
                                </button>
                            </form>
                        </div>
                        <div v-show="showSearch" @click="showSearch = false" class="fixed inset-0 z-40" />
                    </div>

                    <!-- Wishlist -->
                    <Link v-if="$page.props.auth.user" :href="route('wishlist.index')" class="hover:text-primary transition" title="Ma Liste de Souhaits">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </Link>
                    
                    <!-- User Dropdown -->
                    <div v-if="$page.props.auth.user" class="relative hidden sm:block text-white">
                        <button @click="showUserMenu = !showUserMenu" class="flex items-center gap-2 hover:text-primary transition">
                            <Icon name="user" className="w-6 h-6" />
                            <span class="hidden md:inline font-bold text-sm">{{ $page.props.auth.user.name }}</span>
                            <svg class="w-4 h-4 hidden md:inline" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div v-show="showUserMenu" @click="showUserMenu = false" class="fixed inset-0 z-40" />
                        <div v-show="showUserMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                            <Link :href="$page.props.auth.user.role === 'admin' ? route('admin.dashboard') : route('dashboard')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 font-bold">
                                Mon Compte
                            </Link>
                            <Link :href="route('profile.edit')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 font-medium">
                                Profil
                            </Link>
                            <hr class="my-1">
                            <Link :href="route('logout')" method="post" as="button" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 font-bold">
                                Déconnexion
                            </Link>
                        </div>
                    </div>
                    <Link v-else :href="route('login')" class="hidden sm:flex items-center gap-1 hover:text-primary transition font-bold text-sm uppercase text-white">
                        Connexion
                    </Link>

                    <div class="relative">
                        <Link :href="route('cart.index')" class="hover:text-primary transition block">
                            <Icon name="cart" className="w-6 h-6" />
                            <span v-if="cart.count > 0" class="absolute -top-2 -right-2 bg-primary text-secondary text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full text-shadow-none">{{ cart.count }} </span>
                        </Link>
                    </div>
                </div>

            </div>
        </div>

        <!-- Mobile Menu -->
        <div v-show="showMobileMenu" class="lg:hidden border-t border-gray-700 bg-secondary">
            <nav class="px-4 py-4 space-y-3 font-bold uppercase text-sm">
                <Link @click="showMobileMenu = false" :href="route('shop.index')" class="block text-white hover:text-primary transition py-2">
                    Boutique
                </Link>
                <Link @click="showMobileMenu = false" :href="route('shop.index', { sort: 'newest' })" class="block text-white hover:text-primary transition py-2">
                    Nouveautés
                </Link>
                <Link @click="showMobileMenu = false" :href="route('shop.index', { type: 'bundles' })" class="block text-primary hover:text-white transition py-2 flex items-center gap-1">
                    Bundles 🎁
                </Link>
                
                <hr class="border-gray-700">
                
                <template v-if="$page.props.auth.user">
                    <Link @click="showMobileMenu = false" :href="$page.props.auth.user.role === 'admin' ? route('admin.dashboard') : route('dashboard')" class="block text-white hover:text-primary transition py-2">
                        Mon Compte
                    </Link>
                    <Link @click="showMobileMenu = false" :href="route('profile.edit')" class="block text-white hover:text-primary transition py-2">
                        Profil
                    </Link>
                    <Link @click="showMobileMenu = false" :href="route('logout')" method="post" as="button" class="block w-full text-left text-red-500 hover:text-red-400 transition py-2 uppercase font-bold text-sm">
                        Déconnexion
                    </Link>
                </template>
                <Link v-else @click="showMobileMenu = false" :href="route('login')" class="block text-primary hover:text-white transition py-2">
                    Connexion
                </Link>
            </nav>
        </div>
    </header>
</template>
