<script setup lang="ts">
import type { SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage<SharedData>();
const year = new Date().getFullYear();
</script>

<template>
    <footer class="site-footer">
        <span>Built by Cindy A. Francas</span>
        <Link :href="route('dashboard')">{{ page.props.auth.user ? 'Dashboard' : 'Owner sign in' }}</Link>
        <span>{{ year }}</span>
    </footer>
</template>
