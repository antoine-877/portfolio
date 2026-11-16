<script setup>
import { Head, Link } from "@inertiajs/vue3";
import ProjectCard from "@/components/ProjectCard.vue";
import { Button } from "@/components/ui/button";
import { contact } from "@/routes";
import { index as projectsIndex } from "@/routes/projects";

// Récupère les données transmises par HomeController.
defineProps({
    author: String,
    projects: Array,
});
</script>

<template>
    <!-- Définit le titre de la page dans le navigateur -->
    <Head title="Accueil">
        <meta
            head-key="description"
            name="description"
            content="Portfolio de Antoine Mertens, développeur web Laravel et Vue.js à Wavre."
        />
    </Head>

    <!-- SECTION 1 : Présentation -->
    <section class="space-y-4 py-12 md:py-20">
        <p class="font-medium text-brand">Développer web</p>

        <h1 class="font-display text-4xl font-bold md:text-6xl">
            Bonjour, je suis {{ author }}
        </h1>

        <div class="max-w-prose space-y-4 text-lg text-muted-foreground">
            <p>
                Jeune développeur web, je conçois et réalise des sites web et
                des applications, notamment à l'aide des frameworks Laravel et
                Vue.js.
            </p>

            <div>
                <p class="font-medium text-foreground">
                    Mes compétences techniques :
                </p>
                <ul class="mt-2 list-disc space-y-1 pl-6">
                    <li>Langages : HTML, CSS, JavaScript, PHP et SQL.</li>
                    <li>Frameworks : Laravel et Vue.js.</li>
                </ul>
            </div>

            <div>
                <p class="font-medium text-foreground">
                    Mes connaissances complémentaires :
                </p>
                <ul class="mt-2 list-disc space-y-1 pl-6">
                    <li>
                        UI/UX design : notions d'utilisation d'Affinity, Canva,
                        Photoshop et Illustrator.
                    </li>
                    <li>CMS : connaissances de base de WordPress.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- SECTION 2 : Présentation des projets récents -->
    <section class="space-y-6">
        <h2 class="font-display text-2xl font-bold">Projets récents</h2>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Crée une carte pour chaque projet reçu -->
            <ProjectCard
                v-for="project in projects"
                :key="project.slug"
                :project="project"
            />
        </div>

        <!-- Lien vers la liste complète des projets -->
        <Link :href="projectsIndex()" class="inline-block text-brand underline">
            Tous les projets
        </Link>
    </section>

    <!-- SECTION 3 : Invitation à contacter -->
    <section class="my-16 rounded-lg bg-brand p-8 text-white">
        <h2 class="font-display text-2xl font-bold">Un projet en tête ?</h2>

        <p class="mt-2">Écrivez-moi, je réponds sous deux jours.</p>

        <Button as-child variant="secondary" class="mt-4">
            <Link :href="contact()">Me contacter</Link>
        </Button>
    </section>
</template>
