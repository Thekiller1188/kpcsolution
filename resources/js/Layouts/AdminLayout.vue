<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-gray-100 flex">
        <!-- Admin Sidebar -->
        <aside class="w-64 bg-secondary text-white flex-shrink-0">
            <div class="p-6">
                <img src="/logo.png" alt="KPC Solution" class="w-full h-auto">
            </div>
            
            <nav class="mt-8 px-4 space-y-2">
                <Link :href="route('admin.dashboard')" 
                      class="block px-4 py-2 rounded transition" 
                      :class="route().current('admin.dashboard') ? 'bg-primary text-secondary font-bold' : 'text-gray-400 hover:text-white hover:bg-white/10'">
                    Tableau de Bord
                </Link>
                
                <Link :href="route('admin.orders.index')"
                      class="block px-4 py-2 rounded transition"
                      :class="route().current('admin.orders.*') ? 'bg-primary text-secondary font-bold' : 'text-gray-400 hover:text-white hover:bg-white/10'">
                    Commandes
                </Link>

                <Link :href="route('admin.products.index')"
                      class="block px-4 py-2 rounded transition"
                      :class="route().current('admin.products.*') ? 'bg-primary text-secondary font-bold' : 'text-gray-400 hover:text-white hover:bg-white/10'">
                    Produits
                </Link>
                <Link :href="route('admin.categories.index')"
                      class="block px-4 py-2 rounded transition"
                      :class="route().current('admin.categories.*') ? 'bg-primary text-secondary font-bold' : 'text-gray-400 hover:text-white hover:bg-white/10'">
                    Catégories
                </Link>

                <Link :href="route('admin.users.index')"
                      class="block px-4 py-2 rounded transition"
                      :class="route().current('admin.users.*') ? 'bg-primary text-secondary font-bold' : 'text-gray-400 hover:text-white hover:bg-white/10'">
                    Utilisateurs
                </Link>
                
                <Link :href="route('admin.homepage.index')" 
                      class="block px-4 py-2 rounded transition"
                      :class="route().current('admin.homepage.*') ? 'bg-primary text-secondary font-bold' : 'text-gray-400 hover:text-white hover:bg-white/10'">
                    Page d'Accueil
                </Link>

                <Link :href="route('admin.promotions.index')" 
                      class="block px-4 py-2 rounded transition"
                      :class="route().current('admin.promotions.*') ? 'bg-primary text-secondary font-bold' : 'text-gray-400 hover:text-white hover:bg-white/10'">
                    Promotions
                </Link>

                <Link :href="route('admin.discount-campaigns.index')" 
                      class="block px-4 py-2 rounded transition"
                      :class="route().current('admin.discount-campaigns.*') ? 'bg-primary text-secondary font-bold' : 'text-gray-400 hover:text-white hover:bg-white/10'">
                    🏷️ Campagnes de Réduction
                </Link>

                <Link :href="route('admin.bundles.index')" 
                      class="block px-4 py-2 rounded transition"
                      :class="route().current('admin.bundles.*') ? 'bg-primary text-secondary font-bold' : 'text-gray-400 hover:text-white hover:bg-white/10'">
                    🎁 Bundles
                </Link>

                <Link href="/" class="block px-4 py-2 rounded text-gray-400 hover:text-white hover:bg-white/10 transition mt-8">Retour au Site</Link>
                
                <Link :href="route('logout')" method="post" as="button" class="block w-full text-left px-4 py-2 rounded text-gray-400 hover:text-white hover:bg-red-600/20 transition mt-2">
                    Déconnexion
                </Link>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1">
            <!-- Header -->
            <header v-if="$slots.header" class="bg-white shadow">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-8">
                <slot />
            </div>
        </main>
    </div>
</template>
