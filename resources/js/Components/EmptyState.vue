<script setup>
import { Inbox } from '@lucide/vue';

defineProps({ text: String });
</script>

<template>
    <div class="card grid justify-items-center gap-3 py-10 text-center">
        <Inbox class="size-9 text-clay" aria-hidden="true" />
        <p>{{ text }}</p>
        <slot />
    </div>
</template>
