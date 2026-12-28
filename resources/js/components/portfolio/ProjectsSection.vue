<script setup lang="ts">
import type { Project } from '@/types';
import { onBeforeUnmount, onMounted, ref } from 'vue';

defineProps<{ projects: Project[] }>();

// Para if e view project nimo, ma view nimo ang picture
const viewing = ref<Project | null>(null);

const closeOnEscape = (event: KeyboardEvent) => {
    if (event.key === 'Escape') {
        viewing.value = null;
    }
};

onMounted(() => window.addEventListener('keydown', closeOnEscape));
onBeforeUnmount(() => window.removeEventListener('keydown', closeOnEscape));
</script>

<template>
    <!-- Section para sa Projects -->
    <section id="projects" class="projects">
        <h2>Projects</h2>

        <p v-if="projects.length === 0" class="projects-empty">No projects to show yet. Please check back soon.</p>

        <div v-else class="projects-grid">
            <article v-for="project in projects" :key="project.id" class="project-card">
                <img v-if="project.image" :src="project.image" :alt="project.title" class="project-img" />
                <div v-else class="project-img project-img-empty" aria-hidden="true">{{ project.title.charAt(0) }}</div>

                <span class="project-category">{{ project.category }}</span>
                <h3>{{ project.title }}</h3>
                <p>{{ project.description }}</p>
                <p v-if="project.technologies" class="project-tech">{{ project.technologies }}</p>

                <div class="project-actions">
                    <button v-if="project.image" type="button" class="view-project" @click="viewing = project">View Project</button>
                    <a v-if="project.project_url" :href="project.project_url" target="_blank" rel="noopener noreferrer" class="view-project">
                        Visit Link
                    </a>
                </div>
            </article>
        </div>

        <div v-if="viewing" class="lightbox" role="dialog" aria-modal="true" :aria-label="viewing.title" @click.self="viewing = null">
            <button type="button" class="lightbox-close" aria-label="Close" @click="viewing = null">&times;</button>
            <img :src="viewing.image ?? ''" :alt="`${viewing.title} full view`" />
        </div>
    </section>
</template>
