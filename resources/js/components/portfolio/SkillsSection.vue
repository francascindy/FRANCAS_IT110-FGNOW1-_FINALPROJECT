<script setup lang="ts">
const skills = [
    { name: 'HTML', description: 'Building the structure of web pages.' },
    { name: 'CSS', description: 'Styling layouts, colors, and spacing.' },
    { name: 'Web Development', description: 'Creating small web systems and websites.' },
    { name: 'Git and GitHub', description: 'Tracking changes with version control.' },
    { name: 'Problem Solving', description: 'Breaking problems into clear steps.' },
    { name: 'Teamwork', description: 'Collaborating on class projects.' },
];
</script>

<template>
    <!-- Section para sa Skills -->
    <section id="skills" class="skills">
        <h2>Skills</h2>

        <div class="skills-grid">
            <div v-for="skill in skills" :key="skill.name" class="skill-card">
                <h3>{{ skill.name }}</h3>
                <p>{{ skill.description }}</p>
            </div>
        </div>
    </section>
</template>
