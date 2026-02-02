<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Inscription" />

        <div class="max-w-md mx-auto py-12 px-4">
            <h1 class="text-3xl font-black uppercase text-center mb-8 tracking-tighter">Créer un compte</h1>

            <form @submit.prevent="submit" class="bg-gray-50 p-8 rounded-lg shadow-sm">
                <div>
                    <InputLabel for="name" value="Nom Complet" class="uppercase font-bold text-xs tracking-wider" />

                    <TextInput
                        id="name"
                        type="text"
                        class="mt-1 block w-full border-gray-200 focus:border-black focus:ring-black rounded-none h-12"
                        v-model="form.name"
                        required
                        autofocus
                        autocomplete="name"
                    />

                    <InputError class="mt-2" :message="form.errors.name" />
                </div>

                <div class="mt-4">
                    <InputLabel for="email" value="Email" class="uppercase font-bold text-xs tracking-wider" />

                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full border-gray-200 focus:border-black focus:ring-black rounded-none h-12"
                        v-model="form.email"
                        required
                        autocomplete="username"
                    />

                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <div class="mt-4">
                    <InputLabel for="password" value="Mot de passe" class="uppercase font-bold text-xs tracking-wider" />

                    <TextInput
                        id="password"
                        type="password"
                        class="mt-1 block w-full border-gray-200 focus:border-black focus:ring-black rounded-none h-12"
                        v-model="form.password"
                        required
                        autocomplete="new-password"
                    />

                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <div class="mt-4">
                    <InputLabel
                        for="password_confirmation"
                        value="Confirmer le mot de passe"
                        class="uppercase font-bold text-xs tracking-wider"
                    />

                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="mt-1 block w-full border-gray-200 focus:border-black focus:ring-black rounded-none h-12"
                        v-model="form.password_confirmation"
                        required
                        autocomplete="new-password"
                    />

                    <InputError
                        class="mt-2"
                        :message="form.errors.password_confirmation"
                    />
                </div>

                <div class="mt-8 flex flex-col gap-4">
                    <PrimaryButton
                        class="w-full justify-center bg-primary text-secondary hover:bg-black hover:text-primary font-bold uppercase tracking-widest h-12 rounded-none transition duration-300"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        S'inscrire
                    </PrimaryButton>

                    <div class="text-center mt-4">
                        <Link
                            :href="route('login')"
                            class="text-sm text-gray-600 hover:text-black font-bold uppercase"
                        >
                            Déjà inscrit? Se connecter
                        </Link>
                    </div>
                </div>
            </form>
        </div>
    </GuestLayout>
</template>
