<script setup>
import { Head, Link } from "@inertiajs/vue3";
defineProps({
    project: Object,
});
</script>

<template>
    <Head :title="project.title">
        <meta
            head-key="description"
            name="description"
            :content="project.summary"
        />
    </Head>

    <article>
        <h1>{{ project.title }}</h1>
        <p>{{ project.summary }}</p>

        <!-- Image de couverture du projet -->
        <img
            v-if="project.cover_url"
            :src="project.cover_url"
            alt=""
            width="1200"
            height="675"
            class="aspect-video w-full rounded-lg object-cover"
        />

        <!-- Technologies utilisées -->
        <ul>
            <li v-for="tag in project.tags" :key="tag">
                {{ tag }}
            </li>
        </ul>

        <!-- Contenu riche mis en forme avec Typography -->
        <div
            class="prose max-w-none dark:prose-invert prose-a:text-brand"
            v-html="project.content"
        ></div>

        <!-- Lien vers la démonstration -->
        <a v-if="project.demo_url" :href="project.demo_url"> Démo </a>

        <!-- Lien vers le dépôt du code -->
        <a v-if="project.repo_url" :href="project.repo_url"> Code </a>
    </article>
</template>
