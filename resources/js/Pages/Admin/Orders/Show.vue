<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import OrderTimeline from '@/Components/OrderTimeline.vue';

const props = defineProps({
    order: Object
});

const form = useForm({
    status: props.order.status
});

const trackingForm = useForm({
    tracking_number: props.order.tracking_number || ''
});

const updateStatus = () => {
    form.post(route('admin.orders.status', props.order.id));
};

const updateTracking = () => {
    trackingForm.post(route('admin.orders.tracking', props.order.id));
};

const statuses = ['pending', 'processing', 'completed', 'cancelled'];
</script>

<template>
    <Head :title="`Commande #${order.id}`" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Commande #{{ order.id }}
                </h2>
                <Link :href="route('admin.orders.index')" class="text-sm text-gray-600 hover:text-black hover:underline">
                    Retour
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <!-- Main details -->
                    <div class="col-span-2">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                            <h3 class="font-bold uppercase mb-4 text-lg border-b pb-2">Articles</h3>
                            <div v-for="item in order.items" :key="item.id" class="flex items-center gap-4 py-4 border-b last:border-0">
                                <div class="w-16 h-16 bg-gray-50 flex items-center justify-center rounded border border-gray-100 overflow-hidden">
                                    <img v-if="item.product && item.product.images && item.product.images[0]" :src="'/' + item.product.images[0]" class="w-full h-full object-contain" />
                                    <img v-else-if="item.product_image" :src="'/' + item.product_image" class="w-full h-full object-contain" />
                                    <span v-else>📦</span>
                                </div>
                                <div class="flex-1">
                                    <p class="font-bold uppercase text-sm">
                                        <span v-if="item.bundle" class="text-purple-600 mr-1">🎁</span>
                                        {{ item.product ? item.product.name : (item.product_name || 'Produit supprimé') }}
                                    </p>
                                    <p class="text-xs text-gray-500">{{ item.quantity }} x {{ item.price.toLocaleString() }} DA</p>
                                    
                                    <!-- Bundle Contents -->
                                    <div v-if="item.bundle && item.bundle.products" class="mt-2 pl-4 border-l-2 border-purple-200">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1 underline">Contenu du Bundle:</p>
                                        <div v-for="bundleProduct in item.bundle.products" :key="bundleProduct.id" class="text-[10px] text-gray-500 flex items-center gap-2 mb-1">
                                            <span>•</span>
                                            <span>{{ bundleProduct.name }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="font-bold">
                                    {{ (item.price * item.quantity).toLocaleString() }} DA
                                </div>
                            </div>
                            <div class="flex justify-end pt-4 gap-8 font-black text-xl uppercase">
                                <span>Total</span>
                                <span class="text-primary text-shadow">{{ order.total_price.toLocaleString() }} DA</span>
                            </div>
                        </div>

                        <!-- Order Timeline -->
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <h3 class="font-bold uppercase mb-6 text-lg">Suivi de la Commande</h3>
                            <OrderTimeline :status="order.status" />
                        </div>
                    </div>

                    <!-- Sidebar Info -->
                    <div class="space-y-6">
                        <!-- Status Update -->
                        <div class="bg-white p-6 rounded-lg shadow-sm">
                            <h3 class="font-bold uppercase mb-4 text-sm text-gray-500">Action</h3>
                            <form @submit.prevent="updateStatus" class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Statut de la commande</label>
                                    <select v-model="form.status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                        <option v-for="s in statuses" :key="s" :value="s" class="uppercase">{{ s }}</option>
                                    </select>
                                </div>
                                <button type="submit" :disabled="form.processing" class="w-full py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition rounded">
                                    Mettre à jour
                                </button>
                            </form>
                        </div>

                        <!-- Tracking Number -->
                        <div class="bg-white p-6 rounded-lg shadow-sm">
                            <h3 class="font-bold uppercase mb-4 text-sm text-gray-500">Numéro de Suivi</h3>
                            <form @submit.prevent="updateTracking" class="space-y-4">
                                <div>
                                    <input 
                                        v-model="trackingForm.tracking_number" 
                                        type="text" 
                                        placeholder="Ex: YLDZ123456789" 
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                                    >
                                </div>
                                <button type="submit" :disabled="trackingForm.processing" class="w-full py-2 bg-black text-white font-bold uppercase hover:bg-gray-800 transition rounded">
                                    Mettre à jour
                                </button>
                            </form>
                        </div>

                         <!-- Customer Info -->
                         <div class="bg-white p-6 rounded-lg shadow-sm">
                            <h3 class="font-bold uppercase mb-4 text-sm text-gray-500">Client</h3>
                            <div class="text-sm space-y-2">
                                <p><span class="font-bold">Nom:</span> {{ order.user.name }}</p>
                                <p><span class="font-bold">Email:</span> {{ order.user.email }}</p>
                                <p><span class="font-bold">Tel:</span> {{ order.phone }}</p>
                            </div>
                        </div>

                        <!-- Shipping Info -->
                        <div class="bg-white p-6 rounded-lg shadow-sm">
                            <h3 class="font-bold uppercase mb-4 text-sm text-gray-500">Livraison</h3>
                            <div class="text-sm space-y-2">
                                <p><span class="font-bold">Wilaya:</span> {{ order.wilaya }}</p>
                                <p><span class="font-bold">Adresse:</span></p>
                                <p class="text-gray-600">{{ order.shipping_address }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AdminLayout>
</template>
<style scoped>
    .text-shadow {
        text-shadow: 1px 1px 0 rgba(0,0,0,0.1);
    }
</style>
