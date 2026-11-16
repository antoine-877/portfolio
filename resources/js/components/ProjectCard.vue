<script setup>
import { Link } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { show } from '@/routes/projects';

// Reçoit les informations d'un projet depuis la page parent.
defineProps({
    project: Object,
});
</script>

<template>
    <!-- Carte individuelle du projet -->
    <article class="overflow-hidden rounded-lg border bg-card">

        <!-- Image de couverture : affichée uniquement si disponible -->
        <img
            v-if="project.cover_url"
            :src="project.cover_url"
            alt=""
            width="1200"
            height="675"
            loading="lazy"
            class="aspect-video w-full object-cover"
        />

        <div class="space-y-2 p-4">

            <!-- Titre du projet avec lien vers sa fiche -->
            <h3 class="font-display text-lg font-bold">
                <Link :href="show(project)" class="hover:text-brand">
                    {{ project.title }}
                </Link>
            </h3>

            <!-- Résumé du projet -->
            <p class="text-sm text-muted-foreground">
                {{ project.summary }}
            </p>

            <!-- Badges : affichés uniquement si des tags existent -->
            <ul v-if="project.tags" class="flex flex-wrap gap-2">
                <li v-for="tag in project.tags" :key="tag">
                    <Badge variant="secondary">{{ tag }}</Badge>
                </li>
            </ul>

        </div>
    </article>
</template>