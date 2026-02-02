<script setup>
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    nextTick(() => passwordInput.value.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;

    form.reset();
};
</script>

<template>
    <section class="space-y-6">
        <header>
            <h2 class="text-2xl font-black uppercase text-red-600 tracking-tight">
                Supprimer le compte
            </h2>

            <p class="mt-1 text-sm text-gray-500 font-medium">
                Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées. Avant de supprimer votre compte, veuillez télécharger toutes les données ou informations que vous souhaitez conserver.
            </p>
        </header>

        <button 
           @click="confirmUserDeletion"
           class="bg-red-600 text-white px-8 py-3 font-bold uppercase tracking-wider hover:bg-black transition-all duration-300"
        >
            Supprimer mon compte
        </button>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-8 bg-white">
                <h2 class="text-2xl font-black uppercase text-secondary tracking-tight mb-4">
                    Êtes-vous sûr de vouloir supprimer votre compte ?
                </h2>

                <p class="text-sm text-gray-500 font-medium mb-8">
                    Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées. Veuillez saisir votre mot de passe pour confirmer que vous souhaitez supprimer définitivement votre compte.
                </p>

                <div class="mt-6">
                    <InputLabel for="password" value="Mot de passe" class="sr-only" />

                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="block w-full border-gray-100 bg-gray-50/50 h-12 focus:ring-primary focus:border-primary font-bold transition-all"
                        placeholder="Mot de passe"
                        @keyup.enter="deleteUser"
                    />

                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <div class="mt-8 flex justify-end gap-4">
                    <button 
                        class="px-6 py-2 border-2 border-gray-100 font-bold uppercase text-xs hover:bg-gray-50 transition-all"
                        @click="closeModal"
                    >
                        Annuler
                    </button>

                    <button
                        class="px-6 py-2 bg-red-600 text-white font-bold uppercase text-xs hover:bg-black transition-all disabled:opacity-50"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        Supprimer définitivement
                    </button>
                </div>
            </div>
        </Modal>
    </section>
</template>
