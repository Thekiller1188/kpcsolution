<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Connexion" />

        <div class="max-w-md mx-auto py-12 px-4">
            <h1 class="text-3xl font-black uppercase text-center mb-8 tracking-tighter">Se Connecter</h1>

            <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
                {{ status }}
            </div>

            <form @submit.prevent="submit" class="bg-gray-50 p-8 rounded-lg shadow-sm">
                <div>
                    <InputLabel for="email" value="Email" class="uppercase font-bold text-xs tracking-wider" />

                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full border-gray-200 focus:border-black focus:ring-black rounded-none h-12"
                        v-model="form.email"
                        required
                        autofocus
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
                        autocomplete="current-password"
                    />

                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <div class="mt-4 block">
                    <label class="flex items-center">
                        <Checkbox name="remember" v-model:checked="form.remember" class="text-primary focus:ring-primary rounded-sm" />
                        <span class="ms-2 text-sm text-gray-600">Se souvenir de moi</span>
                    </label>
                </div>

                <div class="mt-8 flex flex-col gap-4">
                    <PrimaryButton
                        class="w-full justify-center bg-primary text-secondary hover:bg-black hover:text-primary font-bold uppercase tracking-widest h-12 rounded-none transition duration-300"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Connexion
                    </PrimaryButton>
                    
                    <div class="flex justify-between text-sm mt-4">
                        <Link
                            :href="route('register')"
                            class="text-gray-600 hover:text-black font-bold uppercase"
                        >
                            Créer un compte
                        </Link>
                        
                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-gray-400 hover:text-gray-600"
                        >
                            Mot de passe oublié?
                        </Link>
                    </div>
                </div>
            </form>
        </div>
    </GuestLayout>
</template>
