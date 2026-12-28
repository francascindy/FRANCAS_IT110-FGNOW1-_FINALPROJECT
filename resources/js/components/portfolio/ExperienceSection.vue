<script setup lang="ts">
const rows = [
    { type: 'Education', title: 'BSIT, Caraga State University — Main Campus', details: '4th Year Student' },
    { type: 'Training', title: 'Python Programming Essentials', details: 'Completed' },
    { type: 'Certification', title: 'HTML (SoloLearn)', details: 'Certificate earned' },
    { type: 'Certification', title: 'CSS (SoloLearn)', details: 'Certificate earned' },
    { type: 'Certification', title: 'JavaScript (SoloLearn)', details: 'Certificate earned' },
];
</script>

<template>
    <!-- Section para sa Education -->
    <section id="experience" class="experience">
        <h2>Education and Experience</h2>

        <table class="edu-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Title</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="row in rows" :key="row.title">
                    <td>{{ row.type }}</td>
                    <td>{{ row.title }}</td>
                    <td>{{ row.details }}</td>
                </tr>
            </tbody>
        </table>
    </section>
</template>
