
<script setup>
import { Link } from '@inertiajs/vue3';
import { Toaster } from '@/components/ui/sonner';
import { about, contact, home } from '@/routes';
import { index as projectsIndex } from '@/routes/projects';
</script>

<template>
    <!-- Conteneur principal : hauteur minimale de l'écran et largeur limitée -->
    <div class="mx-auto flex min-h-screen max-w-5xl flex-col px-4">

        <!-- En-tête : empilé sur mobile, horizontal à partir de sm -->
        <header
            class="flex flex-col gap-3 py-6 sm:flex-row sm:items-center sm:justify-between"
        >
            <!-- Nom redirigeant vers l'accueil -->
            <Link :href="home()" class="font-display text-xl font-bold">
                Antoine Mertens
            </Link>

            <!-- Navigation principale -->
            <nav class="flex gap-5 text-sm font-medium">
                <Link :href="projectsIndex()" class="hover:text-brand">
                    Projets
                </Link>

                <Link :href="about()" class="hover:text-brand">
                    À propos
                </Link>

                <Link :href="contact()" class="hover:text-brand">
                    Contact
                </Link>
            </nav>
        </header>

        <!-- Le contenu de chaque page s'affiche ici -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Pied de page -->
        <footer
            class="flex flex-col gap-2 border-t py-6 text-sm text-muted-foreground sm:flex-row sm:justify-between"
        >
            <p>© Antoine Mertens</p>
        </footer>

        <!-- Affichage des notifications -->
        <Toaster />
    </div>
</template>
