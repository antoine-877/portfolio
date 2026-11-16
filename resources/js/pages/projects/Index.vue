<script setup>
import { Head, Link } from "@inertiajs/vue3";
import { show } from "@/routes/projects";
import ProjectCard from "@/components/ProjectCard.vue";

defineProps({
    projects: Array,
});
</script>

<template>
    <Head title="Mes projets">
        <meta
            head-key="description"
            name="description"
            content="Découvrez les projets de développement web d'Antoine Mertens."
        />
    </Head>

    <!-- Titre de la page -->
    <h1 class="py-8 font-display text-3xl font-bold md:text-4xl">
        Mes projets
    </h1>

    <!-- Grille des projets -->
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <ProjectCard
            v-for="project in projects"
            :key="project.slug"
            :project="project"
        />
    </div>
</template>
