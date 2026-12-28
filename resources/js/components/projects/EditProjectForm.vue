<script setup lang="ts">
import ProjectFields from '@/components/projects/ProjectFields.vue';
import type { Project } from '@/types';
import type { FormKitNode } from '@formkit/core';
import { router } from '@inertiajs/vue3';

const props = defineProps<{ project: Project }>();
const emit = defineEmits<{ saved: [] }>();

// Fill the form with the saved values.
const savedValues = {
    title: props.project.title,
    description: props.project.description,
    category: props.project.category,
    technologies: props.project.technologies ?? '',
    project_url: props.project.project_url ?? '',
    image: props.project.image ?? '',
};

const updateProject = (data: Record<string, string>, node: FormKitNode) =>
    new Promise<void>((resolve) => {
        router.put(route('projects.update', props.project.id), data, {
            preserveScroll: true,
            onSuccess: () => emit('saved'),
            onError: (errors) => node.setErrors([], errors),
            onFinish: () => resolve(),
        });
    });
</script>

<template>
    <FormKit type="form" submit-label="Save changes" :value="savedValues" @submit="updateProject">
        <ProjectFields />
    </FormKit>
</template>
