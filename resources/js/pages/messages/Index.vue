<script setup lang="ts">
import FlashMessage from '@/components/FlashMessage.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem, ContactMessage } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { MailOpen } from 'lucide-vue-next';

defineProps<{ messages: ContactMessage[] }>();

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Inbox', href: '/manage/messages' }];

const markAsRead = (message: ContactMessage) => {
    router.patch(route('messages.read', message.id), {}, { preserveScroll: true });
};

const formatDate = (date: string) => new Date(date).toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });
</script>

<template>
    <Head title="Inbox" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-4 p-4">
            <div>
                <h1 class="text-xl font-semibold">Inbox</h1>
                <p class="text-sm text-muted-foreground">Messages sent from the contact form on your portfolio.</p>
            </div>

            <FlashMessage />

            <p v-if="messages.length === 0" class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">No messages yet.</p>

            <ul v-else class="divide-y rounded-xl border">
                <li v-for="message in messages" :key="message.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start">
                    <div class="min-w-0 flex-1 break-words">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 :class="message.read_at ? 'font-medium' : 'font-bold'">{{ message.subject }}</h2>
                            <span
                                class="rounded px-2 py-0.5 text-xs"
                                :class="message.read_at ? 'bg-muted text-muted-foreground' : 'bg-primary text-primary-foreground'"
                            >
                                {{ message.read_at ? 'Read' : 'Unread' }}
                            </span>
                        </div>
                        <p class="text-xs text-muted-foreground">
                            {{ message.name }} ·
                            <a :href="`mailto:${message.email}`" class="underline underline-offset-2">{{ message.email }}</a>
                            · {{ formatDate(message.created_at) }}
                        </p>
                        <p class="mt-2 whitespace-pre-line text-sm">{{ message.message }}</p>
                    </div>

                    <Button v-if="!message.read_at" variant="outline" size="sm" class="self-start" @click="markAsRead(message)">
                        <MailOpen /> Mark as read
                    </Button>
                </li>
            </ul>
        </div>
    </AppLayout>
</template>
