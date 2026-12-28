<script setup lang="ts">
import { ref } from 'vue';

const links = ['Home', 'About', 'Skills', 'Projects', 'Experience', 'Contact'];
const menuOpen = ref(false);

const anchor = (link: string) => (link === 'Home' ? '#top' : `#${link.toLowerCase()}`);
</script>

<template>
    <header class="site-header">
        <a href="#top" class="mark" aria-label="Back to top">CF</a>

        <button
            type="button"
            class="nav-toggle"
            :class="{ open: menuOpen }"
            aria-label="Toggle menu"
            aria-controls="site-nav"
            :aria-expanded="menuOpen"
            @click="menuOpen = !menuOpen"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Para sa Navigation Menu -->
        <nav id="site-nav" :class="{ open: menuOpen }">
            <a v-for="link in links" :key="link" :href="anchor(link)" @click="menuOpen = false">{{ link }}</a>
        </nav>
    </header>
</template>
