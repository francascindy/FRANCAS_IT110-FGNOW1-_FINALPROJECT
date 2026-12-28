<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import type { Project } from '@/types';
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{ project: Project }>();
const emit = defineEmits<{ close: [] }>();

const deleting = ref(false);

const deleteProject = () => {
    router.delete(route('projects.destroy', props.project.id), {
        preserveScroll: true,
        onStart: () => (deleting.value = true),
        onFinish: () => (deleting.value = false),
        onSuccess: () => emit('close'),
    });
};
</script>

<template>
    <Dialog :open="true" @update:open="emit('close')">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Delete this project?</DialogTitle>
                <DialogDescription>“{{ project.title }}” will be removed from your public portfolio. This cannot be undone.</DialogDescription>
            </DialogHeader>
            <DialogFooter class="gap-2 sm:space-x-0">
                <Button variant="secondary" @click="emit('close')">Cancel</Button>
                <Button variant="destructive" :disabled="deleting" @click="deleteProject">Delete project</Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
