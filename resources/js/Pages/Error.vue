<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Compass } from '@lucide/vue';
import { computed } from 'vue';

const props = defineProps({ status: Number });
const text = computed(() => ({
    403: ['No access', 'Your account cannot open this page.'],
    404: ['Page not found', 'This stall seems to have moved.'],
    429: ['Slow down a moment', 'Too many requests. Wait a minute and try again.'],
    503: ['Back soon', 'The site is being updated.'],
})[props.status] || ['Something went wrong', 'Please try again. If it keeps happening, contact the market office.']);
</script>

<template>
    <Head :title="text[0]" />
    <div class="wrap grid justify-items-center gap-4 pt-20 pb-16 text-center">
        <Compass class="size-14 text-clay" />
        <h1 class="text-4xl">{{ text[0] }}</h1>
        <p class="text-lg">{{ text[1] }}</p>
        <div class="flex gap-3"><Link href="/" class="btn">Go to the home page</Link><Link href="/search" class="btn btn-line">Search</Link></div>
    </div>
</template>
