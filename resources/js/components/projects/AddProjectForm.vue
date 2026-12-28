<script setup lang="ts">
import ProjectFields from '@/components/projects/ProjectFields.vue';
import type { FormKitNode } from '@formkit/core';
import { router } from '@inertiajs/vue3';

const emit = defineEmits<{ saved: [] }>();

const addProject = (data: Record<string, string>, node: FormKitNode) =>
    new Promise<void>((resolve) => {
        router.post(route('projects.store'), data, {
            preserveScroll: true,
            onSuccess: () => emit('saved'),
            onError: (errors) => node.setErrors([], errors),
            onFinish: () => resolve(),
        });
    });
</script>

<template>
    <FormKit type="form" submit-label="Add project" @submit="addProject">
        <ProjectFields />
    </FormKit>
</template>
