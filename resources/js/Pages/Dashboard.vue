<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import OrderTimeline from '@/Components/OrderTimeline.vue';

defineProps({
    orders: Array
});

const statusColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    processing: 'bg-blue-100 text-blue-800',
    completed: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800'
};
</script>

<template>
    <Head title="Mon Compte" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-4xl font-black uppercase tracking-tight">
                Mon Compte
            </h2>
            <div class="text-xs text-gray-400 mt-2 uppercase font-bold tracking-widest">
                Accueil / Tableau de bord
            </div>
        </template>

        <div class="py-12 px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Sidebar / Quick Info -->
                    <div class="col-span-1">
                        <div class="bg-white p-8 border-2 border-gray-100 rounded-xl hover:border-primary/20 transition-all">
                            <h3 class="font-black uppercase mb-6 text-xl tracking-tight text-secondary">Mes Informations</h3>
                            <div class="space-y-4 mb-8">
                                <div>
                                    <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Nom</p>
                                    <p class="font-bold text-lg text-secondary">{{ $page.props.auth.user.name }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Email</p>
                                    <p class="font-bold text-lg text-secondary">{{ $page.props.auth.user.email }}</p>
                                </div>
                            </div>
                            <Link :href="route('profile.edit')" class="inline-block w-full py-4 bg-secondary text-white text-center font-bold uppercase tracking-widest text-xs hover:bg-primary hover:text-secondary transition-all duration-300 rounded overflow-hidden">
                                Modifier mon profil
                            </Link>
                        </div>
                    </div>

                    <!-- Main Content / Orders -->
                    <div class="col-span-2 space-y-8">
                         <div class="bg-white p-8 border-2 border-gray-100 rounded-xl">
                            <h3 class="font-black uppercase mb-8 text-2xl tracking-tight text-secondary flex items-center gap-2">
                                Mes Commandes 
                                <span class="text-sm bg-gray-100 px-2 py-1 rounded text-gray-500 font-bold" v-if="orders.length">#{{ orders.length }}</span>
                            </h3>
                            
                            <div v-if="orders.length > 0" class="space-y-8">
                                <div v-for="order in orders" :key="order.id" class="group border-2 border-gray-50 rounded-xl p-6 hover:border-primary/20 transition-all">
                                    <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-4">
                                        <div>
                                            <div class="flex items-center gap-2 mb-1">
                                                <p class="font-black text-secondary text-2xl uppercase tracking-tighter">Commande #{{ order.id }}</p>
                                                <span class="px-2 py-1 text-[10px] font-black uppercase rounded bg-gray-100 text-gray-600">
                                                    {{ order.status }}
                                                </span>
                                            </div>
                                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">
                                                {{ new Date(order.created_at).toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric' }) }}
                                            </p>
                                        </div>
                                        <div class="text-left sm:text-right">
                                            <p class="text-[10px] font-black tracking-widest text-gray-400 uppercase">Total</p>
                                            <p class="text-3xl font-black text-primary">{{ order.total_price.toLocaleString() }} DA</p>
                                        </div>
                                    </div>

                                    <!-- Order Items -->
                                    <div class="space-y-4 mb-6 pt-4 border-t-2 border-dashed border-gray-100">
                                        <div v-for="item in order.items" :key="item.id" class="flex items-center gap-4">
                                            <div class="w-16 h-16 bg-gray-50 rounded-lg border-2 border-gray-50 flex-shrink-0 overflow-hidden group-hover:border-primary/10 transition-all">
                                                <img v-if="item.product && item.product.images && item.product.images[0]" :src="'/' + item.product.images[0]" class="w-full h-full object-contain p-2" />
                                                <img v-else-if="item.product_image" :src="'/' + item.product_image" class="w-full h-full object-contain p-2" />
                                                <span v-else class="flex items-center justify-center w-full h-full text-2xl">📦</span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="font-bold text-secondary uppercase truncate text-sm tracking-tight">{{ item.product ? item.product.name : (item.product_name || 'Produit supprimé') }}</p>
                                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ item.quantity }} x {{ item.price.toLocaleString() }} DA</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tracking Number -->
                                    <div v-if="order.tracking_number" class="mb-6 p-4 bg-gray-50 rounded-lg border-l-4 border-primary">
                                        <p class="text-[10px] font-black tracking-widest text-gray-400 uppercase mb-1">Numéro de Suivi</p>
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono font-bold text-secondary text-lg select-all">{{ order.tracking_number }}</span>
                                            <span class="text-xs bg-primary text-secondary px-2 py-0.5 rounded font-bold uppercase cursor-help" title="Utilisez ce numéro sur le site du transporteur">Actif</span>
                                        </div>
                                    </div>

                                    <!-- Order Timeline -->
                                    <div class="mt-4 pt-6 border-t-2 border-gray-50">
                                        <OrderTimeline :status="order.status" />
                                    </div>
                                    
                                    <div class="mt-6 flex justify-between items-center bg-gray-50/50 p-4 rounded-lg text-xs font-bold uppercase tracking-widest">
                                        <span class="text-gray-400">Destination: <span class="text-secondary">{{ order.wilaya }}</span></span>
                                        <Link :href="route('shop.index')" class="text-primary hover:underline">Voir détails</Link>
                                    </div>
                                </div>
                            </div>

                            <div v-else class="text-center py-16">
                                <div class="text-6xl mb-4 opacity-20">🛒</div>
                                <p class="text-gray-500 font-bold uppercase tracking-tight mb-8">Vous n'avez pas encore passé de commande.</p>
                                <Link :href="route('shop.index')" class="inline-block px-12 py-4 bg-secondary text-white font-black uppercase text-sm tracking-widest hover:bg-primary transition-all duration-300 rounded shadow-xl shadow-primary/10">
                                    Découvrir la boutique
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
