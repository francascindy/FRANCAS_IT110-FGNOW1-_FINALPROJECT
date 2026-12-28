<script setup lang="ts">
import AboutSection from '@/components/portfolio/AboutSection.vue';
import ContactSection from '@/components/portfolio/ContactSection.vue';
import ExperienceSection from '@/components/portfolio/ExperienceSection.vue';
import HeroSection from '@/components/portfolio/HeroSection.vue';
import ProjectsSection from '@/components/portfolio/ProjectsSection.vue';
import SiteFooter from '@/components/portfolio/SiteFooter.vue';
import SiteHeader from '@/components/portfolio/SiteHeader.vue';
import SkillsSection from '@/components/portfolio/SkillsSection.vue';
import type { Project } from '@/types';
import { Head } from '@inertiajs/vue3';
import '../../css/portfolio.css';

defineProps<{ projects: Project[] }>();
</script>

<template>
    <Head title="Home" />

    <div class="portfolio">
        <SiteHeader />

        <main>
            <HeroSection />
            <AboutSection />
            <SkillsSection />
            <ProjectsSection :projects="projects" />
            <ExperienceSection />
            <ContactSection />
        </main>

        <SiteFooter />
    </div>
</template>
