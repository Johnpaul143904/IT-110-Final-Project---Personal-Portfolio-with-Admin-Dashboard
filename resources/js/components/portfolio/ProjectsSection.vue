<script setup lang="ts">
interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
}

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <section id="projects" class="p-10">
        <h2 class="mb-6 text-3xl font-bold">
            My Projects
        </h2>

        <p v-if="projects.length === 0">
            No projects available.
        </p>

        <div
            v-for="project in projects"
            :key="project.id"
            class="mb-4 rounded-lg border border-slate-700 p-5"
        >
            <h3 class="text-xl font-bold">
                {{ project.title }}
            </h3>

            <p>{{ project.description }}</p>

            <p>{{ project.category }}</p>

            <a
                v-if="project.project_url"
                :href="project.project_url"
                target="_blank"
                rel="noopener noreferrer"
                class="text-cyan-400"
            >
                View Project
            </a>
        </div>
    </section>
</template>