<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Access denied" />

    <main class="flex min-h-svh flex-col items-center justify-center gap-4 p-6 text-center">
        <p class="text-sm text-muted-foreground">Error 403</p>
        <h1 class="text-2xl font-semibold">Access denied</h1>
        <p class="text-muted-foreground">Only the portfolio owner can open this page.</p>
        <Button as-child><Link href="/dashboard">Back to dashboard</Link></Button>
    </main>
</template>
