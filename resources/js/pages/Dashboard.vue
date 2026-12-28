<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem, SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps<{
    stats: { projects: number; messages: number; unread: number } | null;
}>();

const page = usePage<SharedData>();

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Dashboard', href: '/dashboard' }];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-4 p-4">
            <h1 class="text-xl font-semibold">Welcome, {{ page.props.auth.user.name }}</h1>

            <div v-if="stats" class="grid gap-4 md:grid-cols-2">
                <Link :href="route('projects.index')" class="rounded-xl border p-6 transition-colors hover:bg-accent">
                    <p class="text-sm text-muted-foreground">Saved projects</p>
                    <p class="mt-1 text-3xl font-semibold">{{ stats.projects }}</p>
                    <p class="mt-3 text-sm font-medium underline underline-offset-4">Manage projects</p>
                </Link>
                <Link :href="route('messages.index')" class="rounded-xl border p-6 transition-colors hover:bg-accent">
                    <p class="text-sm text-muted-foreground">Unread messages</p>
                    <p class="mt-1 text-3xl font-semibold">
                        {{ stats.unread }} <span class="text-base font-normal text-muted-foreground">of {{ stats.messages }}</span>
                    </p>
                    <p class="mt-3 text-sm font-medium underline underline-offset-4">Open inbox</p>
                </Link>
            </div>

            <p v-else class="rounded-xl border p-6 text-sm text-muted-foreground">
                You are signed in, but only the portfolio owner can manage projects and messages.
            </p>
        </div>
    </AppLayout>
</template>
