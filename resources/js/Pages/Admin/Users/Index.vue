<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';

const showModal = ref(false);
const itemToDelete = ref(null);

const props = defineProps({
    users: Object,
    filters: Object
});

const search = ref(props.filters?.search || '');

// Watch for search changes and update URL
watch(search, (value) => {
    router.get(route('admin.users.index'), { search: value }, {
        preserveState: true,
        replace: true
    });
});

const deleteUser = (id) => {
    itemToDelete.value = id;
    showModal.value = true;
};

const confirmDelete = () => {
    if (itemToDelete.value) {
        router.delete(route('admin.users.destroy', itemToDelete.value), {
            onFinish: () => {
                showModal.value = false;
                itemToDelete.value = null;
            }
        });
    }
};
</script>

<template>
    <Head title="Gestion des Utilisateurs" />

    <AdminLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Utilisateurs
                </h2>
                <Link :href="route('admin.users.create')" class="bg-primary text-secondary px-4 py-2 rounded font-bold uppercase hover:bg-black hover:text-white transition">
                    Créer un utilisateur
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        
                        <!-- Search Bar -->
                        <div class="mb-6">
                            <input 
                                v-model="search" 
                                type="text" 
                                placeholder="Rechercher par nom ou email..." 
                                class="w-full md:w-96 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"
                            >
                        </div>

                        <!-- Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50 uppercase font-black text-xs text-secondary">
                                    <tr>
                                        <th class="px-6 py-3 text-left tracking-wider">ID</th>
                                        <th class="px-6 py-3 text-left tracking-wider">Nom</th>
                                        <th class="px-6 py-3 text-left tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left tracking-wider">Rôle</th>
                                        <th class="px-6 py-3 text-left tracking-wider">Commandes</th>
                                        <th class="px-6 py-3 text-right tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap font-bold">#{{ user.id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap font-bold">{{ user.name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="user.role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800'" class="px-2 py-1 rounded text-xs font-bold uppercase">
                                                {{ user.role }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 bg-gray-100 rounded text-sm">{{ user.orders_count }} commandes</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <Link :href="route('admin.users.edit', user.id)" class="text-blue-600 hover:text-blue-900 font-bold uppercase transition">Modifier</Link>
                                            <button @click="deleteUser(user.id)" class="text-red-600 hover:text-red-900 font-bold uppercase transition">Supprimer</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                         <!-- Pagination -->
                         <div class="mt-4 flex gap-2 justify-center" v-if="users.links.length > 3">
                            <Link v-for="(link, k) in users.links" :key="k" 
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
        <ConfirmationModal 
            :show="showModal"
            title="Supprimer l'utilisateur"
            message="Êtes-vous sûr de vouloir supprimer cet utilisateur ? cette action est irréversible."
            @close="showModal = false"
            @confirm="confirmDelete"
        />
    </AdminLayout>
</template>
