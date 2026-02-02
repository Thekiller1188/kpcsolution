<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/CartStore';
import { computed } from 'vue';

const cart = useCartStore();

const form = useForm({
    shipping_address: '',
    wilaya: '',
    phone: '',
    items: []
});

const submit = () => {
    form.transform((data) => ({
        ...data,
        items: cart.items.map(item => ({ 
            id: item.id, 
            quantity: item.quantity,
            is_bundle: item.is_bundle || false
        }))
    })).post(route('checkout.store'), {
        onSuccess: () => {
            cart.clearCart();
        }
    });
};

const wilayas = [
    'Adrar', 'Chlef', 'Laghouat', 'Oum El Bouaghi', 'Batna', 'Béjaïa', 'Biskra', 'Béchar', 
    'Blida', 'Bouira', 'Tamanrasset', 'Tébessa', 'Tlemcen', 'Tiaret', 'Tizi Ouzou', 
    'Alger', 'Djelfa', 'Jijel', 'Sétif', 'Saïda', 'Skikda', 'Sidi Bel Abbès', 'Annaba', 
    'Guelma', 'Constantine', 'Médéa', 'Mostaganem', 'M\'Sila', 'Mascara', 'Ouargla', 'Oran'
    // ... add more if needed (58 total in reality)
];
</script>

<template>
    <Head title="Paiement" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-bold uppercase leading-tight text-gray-800">
                Validation de la commande
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Form -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="font-bold uppercase mb-6 text-lg border-b pb-2">Adresse de Livraison</h3>
                        
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700">Adresse Complète</label>
                                <textarea id="address" v-model="form.shipping_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"></textarea>
                                <p v-if="form.errors.shipping_address" class="text-red-500 text-xs mt-1">{{ form.errors.shipping_address }}</p>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="wilaya" class="block text-sm font-medium text-gray-700">Wilaya</label>
                                    <select id="wilaya" v-model="form.wilaya" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                        <option value="">Choisir une Wilaya</option>
                                        <option v-for="w in wilayas" :key="w" :value="w">{{ w }}</option>
                                    </select>
                                    <p v-if="form.errors.wilaya" class="text-red-500 text-xs mt-1">{{ form.errors.wilaya }}</p>
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700">Téléphone</label>
                                    <input type="text" id="phone" v-model="form.phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary" placeholder="0555...">
                                    <p v-if="form.errors.phone" class="text-red-500 text-xs mt-1">{{ form.errors.phone }}</p>
                                </div>
                            </div>

                            <div class="bg-gray-50 p-4 rounded text-sm text-gray-600">
                                <p class="font-bold mb-1">Paiement à la livraison (COD)</p>
                                <p>Vous paierez en espèces à la réception de votre colis.</p>
                            </div>

                            <button type="submit" :disabled="form.processing || cart.count === 0" class="w-full py-4 bg-primary text-secondary font-black uppercase tracking-wider hover:bg-black hover:text-white transition shadow-lg disabled:opacity-50">
                                {{ form.processing ? 'Traitement...' : 'Confirmer la commande' }}
                            </button>
                        </form>
                    </div>

                    <!-- Summary -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit">
                        <h3 class="font-bold uppercase mb-6 text-lg border-b pb-2">Récapitulatif</h3>
                        
                        <div v-if="cart.count > 0" class="space-y-4 mb-6 max-h-96 overflow-y-auto pr-2">
                             <div v-for="item in cart.items" :key="item.id + (item.is_bundle ? '-bundle' : '-product')" class="flex items-center gap-4">
                                <div class="w-16 h-16 border rounded p-1 flex-shrink-0">
                                     <img v-if="item.image" :src="'/' + item.image" class="w-full h-full object-contain" />
                                     <div v-else class="w-full h-full bg-gray-50 flex items-center justify-center">O</div>
                                </div>
                                <div class="flex-1 text-sm">
                                    <p class="font-bold line-clamp-1">{{ item.name }}</p>
                                    <p class="text-gray-500">{{ item.quantity }} x {{ item.price.toLocaleString() }} DA</p>
                                </div>
                                <div class="font-bold">
                                    {{ (item.price * item.quantity).toLocaleString() }} DA
                                </div>
                             </div>
                        </div>
                        <div v-else class="text-center py-8 text-gray-500">
                            Votre panier est vide.
                        </div>

                        <div class="border-t pt-4">
                            <div class="flex justify-between items-center text-xl font-black uppercase">
                                <span>Total</span>
                                <span class="text-primary text-shadow">{{ cart.total.toLocaleString() }} DA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
<style scoped>
    .text-shadow {
        text-shadow: 1px 1px 0 rgba(0,0,0,0.1);
    }
</style>
