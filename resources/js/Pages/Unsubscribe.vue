<script setup>
import { Head, router } from '@inertiajs/vue3';
import { MailX } from '@lucide/vue';

defineProps({ email: String, action: String });
</script>

<template>
    <Head title="Unsubscribe" />
    <div class="wrap grid justify-items-center gap-4 pt-20 pb-12 text-center">
        <MailX class="size-12 text-clay" />
        <h1 class="text-3xl">Stop market emails</h1>
        <p>We will no longer email {{ email }}.</p>
        <button type="button" class="btn" @click="router.post(action)">Unsubscribe</button>
    </div>
</template>
