<script setup lang="ts">
import FlashMessage from '@/components/FlashMessage.vue';
import AddProjectForm from '@/components/projects/AddProjectForm.vue';
import DeleteProjectDialog from '@/components/projects/DeleteProjectDialog.vue';
import EditProjectForm from '@/components/projects/EditProjectForm.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem, Project } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{ projects: Project[] }>();

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Manage Projects', href: '/manage/projects' }];

const adding = ref(false);
const editing = ref<Project | null>(null);
const deleting = ref<Project | null>(null);
</script>

<template>
    <Head title="Manage Projects" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-4 p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-semibold">Manage Projects</h1>
                    <p class="text-sm text-muted-foreground">Changes here appear on your public portfolio.</p>
                </div>
                <Button @click="adding = true"><Plus /> Add project</Button>
            </div>

            <FlashMessage />

            <p v-if="projects.length === 0" class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">
                No projects yet. Add your first project to show it on your portfolio.
            </p>

            <ul v-else class="divide-y rounded-xl border">
                <li v-for="project in projects" :key="project.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center">
                    <img v-if="project.image" :src="project.image" alt="" class="h-16 w-24 shrink-0 rounded-md object-cover" />
                    <div v-else class="flex h-16 w-24 shrink-0 items-center justify-center rounded-md bg-muted text-xs text-muted-foreground">
                        No image
                    </div>

                    <div class="min-w-0 flex-1 break-words">
                        <h2 class="font-medium">{{ project.title }}</h2>
                        <p class="text-xs text-muted-foreground">
                            {{ project.category }}<template v-if="project.technologies"> · {{ project.technologies }}</template>
                        </p>
                        <p class="mt-1 line-clamp-2 text-sm text-muted-foreground">{{ project.description }}</p>
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <Button variant="outline" size="sm" :aria-label="`Edit ${project.title}`" @click="editing = project"><Pencil /> Edit</Button>
                        <Button variant="outline" size="sm" :aria-label="`Delete ${project.title}`" @click="deleting = project">
                            <Trash2 /> Delete
                        </Button>
                    </div>
                </li>
            </ul>
        </div>

        <Dialog v-model:open="adding">
            <DialogContent class="max-h-[90svh] overflow-y-auto">
                <DialogHeader>
                    <DialogTitle>Add project</DialogTitle>
                    <DialogDescription>Enter the details to show on your portfolio.</DialogDescription>
                </DialogHeader>
                <AddProjectForm @saved="adding = false" />
            </DialogContent>
        </Dialog>

        <Dialog :open="editing !== null" @update:open="editing = null">
            <DialogContent class="max-h-[90svh] overflow-y-auto">
                <DialogHeader>
                    <DialogTitle>Edit project</DialogTitle>
                    <DialogDescription>Update the details shown on your portfolio.</DialogDescription>
                </DialogHeader>
                <EditProjectForm v-if="editing" :project="editing" @saved="editing = null" />
            </DialogContent>
        </Dialog>

        <DeleteProjectDialog v-if="deleting" :project="deleting" @close="deleting = null" />
    </AppLayout>
</template>
