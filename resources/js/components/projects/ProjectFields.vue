<script setup lang="ts">
const categories = ['Web System', 'Mobile App', 'Desktop App', 'Other'];
</script>

<template>
    <FormKit
        type="text"
        name="title"
        label="Project title"
        validation="required"
        :validation-messages="{ required: 'Please enter a project title.' }"
    />
    <FormKit type="textarea" name="description" label="Description" rows="3" validation="required" />
    <FormKit type="select" name="category" label="Category" placeholder="Choose a category" :options="categories" validation="required" />
    <FormKit type="text" name="technologies" label="Technologies (optional)" placeholder="Laravel, Vue" />
    <FormKit type="text" name="project_url" label="Project link (optional)" placeholder="https://example.com" />
    <FormKit
        type="text"
        name="image"
        label="Image (optional)"
        placeholder="/images/my-project.png"
        help="Use a file from public/images or a full https:// link."
    />
</template>
