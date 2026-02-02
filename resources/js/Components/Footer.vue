<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <footer class="bg-secondary text-gray-300 py-12 border-t border-gray-800 font-sans">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                <!-- Col 1: Categories -->
                <div>
                    <h3 class="text-white font-bold uppercase mb-4 text-sm">Catégories Populaires</h3>
                    <ul class="space-y-2 text-sm">
                        <li><Link href="/shop/mice" class="hover:text-primary transition">Souris Gamer</Link></li>
                        <li><Link href="/shop/keyboards" class="hover:text-primary transition">Claviers Mécaniques</Link></li>
                        <li><Link href="/shop/headsets" class="hover:text-primary transition">Casques Audio</Link></li>
                        <li><Link href="/shop/mousepads" class="hover:text-primary transition">Tapis de Souris</Link></li>
                    </ul>
                </div>

                <!-- Col 2: Info -->
                <div>
                    <h3 class="text-white font-bold uppercase mb-4 text-sm">Informations</h3>
                    <ul class="space-y-2 text-sm">
                        <li><Link href="/about" class="hover:text-primary transition">À Propos</Link></li>
                        <li><Link href="/shipping" class="hover:text-primary transition">Livraison & Retour</Link></li>
                        <li><Link href="/terms" class="hover:text-primary transition">Conditions Générales</Link></li>
                        <li><Link href="/contact" class="hover:text-primary transition">Contactez-nous</Link></li>
                    </ul>
                </div>

                <!-- Col 3: About -->
                <div>
                    <h3 class="text-white font-bold uppercase mb-4 text-sm">À Propos de Nous</h3>
                    <p class="text-sm leading-relaxed text-gray-400">
                        SSJ STORE est votre destination numéro 1 en Algérie pour le matériel Gaming & Esports haute performance.
                    </p>
                </div>

                <!-- Col 4: Newsletter -->
                <div>
                    <h3 class="text-white font-bold uppercase mb-4 text-sm">Newsletter</h3>
                    <p class="text-sm text-gray-400 mb-4">Restez à jour avec nos dernières offres.</p>
                    <form class="flex">
                        <input type="email" placeholder="Votre email" class="bg-gray-800 border-none text-white text-sm w-full px-4 py-3 rounded-l focus:ring-1 focus:ring-primary" />
                        <button class="bg-primary text-secondary font-bold px-4 py-3 rounded-r uppercase text-xs hover:bg-yellow-400 transition">OK</button>
                    </form>
                </div>

            </div>

            <div class="mt-12 pt-8 border-t border-gray-800 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs text-gray-500">© 2024 SSJ STORE. Tous droits réservés.</p>
                <div class="flex gap-4">
                    <!-- Social Icons could go here -->
                </div>
            </div>
        </div>
    </footer>
</template>
