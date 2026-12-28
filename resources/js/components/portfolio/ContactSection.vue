<script setup lang="ts">
import type { SharedData } from '@/types';
import type { FormKitNode } from '@formkit/core';
import { router, usePage } from '@inertiajs/vue3';

const page = usePage<SharedData>();

const sendMessage = (data: Record<string, string>, node: FormKitNode) =>
    new Promise<void>((resolve) => {
        router.post(route('contact.store'), data, {
            preserveScroll: true,
            onSuccess: () => node.reset(),
            onError: (errors) => node.setErrors([], errors),
            onFinish: () => resolve(),
        });
    });
</script>

<template>
    <!-- Para sa Contact na part -->
    <section id="contact" class="contact">
        <h2>Get in touch</h2>
        <p>Open to feedback and collaboration.</p>

        <p v-if="page.props.flash.success" class="contact-sent" role="status">{{ page.props.flash.success }}</p>

        <FormKit type="form" form-class="contact-form" :actions="false" novalidate @submit="sendMessage">
            <FormKit type="text" name="name" label="Name" autocomplete="name" validation="required" />
            <FormKit type="email" name="email" label="Email" autocomplete="email" validation="required|email" />
            <FormKit type="text" name="subject" label="Subject" validation="required" />
            <FormKit type="textarea" name="message" label="Message" rows="5" placeholder="Write your message here..." validation="required" />
            <button type="submit" class="send-btn">Send</button>
        </FormKit>
    </section>
</template>
