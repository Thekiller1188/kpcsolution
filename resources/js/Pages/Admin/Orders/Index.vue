<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    orders: Object,
    filters: Object
});

const search = ref(props.filters?.search || '');

watch(search, (value) => {
    router.get(route('admin.orders.index'), { search: value }, {
        preserveState: true,
        replace: true
    });
});

const form = useForm({
    status: ''
});

const statusColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    processing: 'bg-blue-100 text-blue-800',
    completed: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800'
};
</script>

<template>
    <Head title="Gestion des Commandes" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Commandes
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 overflow-x-auto">

                        <!-- Search Bar -->
                        <div class="mb-6">
                            <input 
                                v-model="search" 
                                type="text" 
                                placeholder="Rechercher par ID ou nom du client..." 
                                class="w-full md:w-96 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                            >
                        </div>
                        
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 uppercase font-black text-xs text-secondary">
                                <tr>
                                    <th class="px-6 py-3 text-left tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left tracking-wider">Client</th>
                                    <th class="px-6 py-3 text-left tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-left tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-right tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="order in orders.data" :key="order.id" class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-bold">#{{ order.id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ order.user.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ new Date(order.created_at).toLocaleDateString() }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-bold">{{ order.total_price.toLocaleString() }} DA</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full uppercase" :class="statusColors[order.status] || 'bg-gray-100'">
                                            {{ order.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <Link :href="route('admin.orders.show', order.id)" class="text-primary hover:text-secondary font-bold uppercase transition">Voir</Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                         <!-- Pagination (Simple Implementation) -->
                         <div class="mt-4 flex gap-2 justify-center" v-if="orders.links.length > 3">
                            <Link v-for="(link, k) in orders.links" :key="k" 
                                :href="link.url || '#'" 
                                v-html="link.label"
                                class="px-4 py-2 border rounded text-sm"
                                :class="{ 'bg-primary text-secondary font-bold': link.active, 'text-gray-500': !link.url }"
                            />
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
