<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profil" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-4xl font-black uppercase tracking-tight">
                Mon Compte
            </h2>
            <div class="text-xs text-gray-400 mt-2 uppercase font-bold tracking-widest">
                Accueil / Paramètres / Profil
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-12 px-4 sm:px-6 lg:px-8">
                <!-- Section: Info -->
                <div class="bg-white border-2 border-gray-100 rounded-xl p-8 hover:border-primary/20 transition-all">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <!-- Section: Security -->
                <div class="bg-white border-2 border-gray-100 rounded-xl p-8 hover:border-primary/20 transition-all">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <!-- Section: Danger Zone -->
                <div class="bg-red-50 border-2 border-red-100 rounded-xl p-8 mt-24">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
