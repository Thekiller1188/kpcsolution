<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    recentOrders: Array
});

const statusColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    processing: 'bg-blue-100 text-blue-800',
    completed: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800'
};
</script>

<template>
    <Head title="Tableau de Bord Admin" />

    <AdminLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-black uppercase mb-8">Tableau de Bord</h1>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Stat Cards -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-primary">
                        <div class="text-gray-500 text-sm font-bold uppercase tracking-wider mb-1">Total Ventes</div>
                        <div class="text-3xl font-black text-secondary">{{ stats?.total_sales || '0 DA' }}</div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-black">
                         <div class="text-gray-500 text-sm font-bold uppercase tracking-wider mb-1">Commandes</div>
                         <div class="text-3xl font-black text-secondary">{{ stats?.orders_count || 0 }}</div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                         <div class="text-gray-500 text-sm font-bold uppercase tracking-wider mb-1">Produits</div>
                         <div class="text-3xl font-black text-secondary">{{ stats?.products_count || 0 }}</div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                         <div class="text-gray-500 text-sm font-bold uppercase tracking-wider mb-1">Clients</div>
                         <div class="text-3xl font-black text-secondary">{{ stats?.users_count || 0 }}</div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold uppercase">Dernières Commandes</h2>
                        <Link :href="route('admin.orders.index')" class="text-sm text-primary hover:text-black font-bold uppercase">Voir tout</Link>
                    </div>
                    
                    <div v-if="recentOrders && recentOrders.length > 0" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Client</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Total</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Statut</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="order in recentOrders" :key="order.id" class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-bold">#{{ order.id }}</td>
                                    <td class="px-4 py-3 text-sm">{{ order.user?.name || 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm font-bold">{{ order.total_price?.toLocaleString() }} DA</td>
                                    <td class="px-4 py-3 text-sm">
                                        <span :class="statusColors[order.status]" class="px-2 py-1 rounded text-xs font-bold uppercase">
                                            {{ order.status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ new Date(order.created_at).toLocaleDateString() }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p v-else class="text-gray-500 italic">Aucune commande récente.</p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
