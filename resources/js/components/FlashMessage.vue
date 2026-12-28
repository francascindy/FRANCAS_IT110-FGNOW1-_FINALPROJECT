<script setup lang="ts">
import type { SharedData } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { CircleCheck } from 'lucide-vue-next';

const page = usePage<SharedData>();
</script>

<template>
    <div
        v-if="page.props.flash.success"
        role="status"
        class="flex items-center gap-2 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-200"
    >
        <CircleCheck class="size-4 shrink-0" />
        {{ page.props.flash.success }}
    </div>
</template>
