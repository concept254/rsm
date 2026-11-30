<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ data: Object });
const text = (value) => value.replace(/&laquo;\s*/, '').replace(/\s*&raquo;/, '');
</script>

<template>
    <nav v-if="data.last_page > 1" aria-label="Pages" class="mt-6 flex flex-wrap justify-center gap-1.5">
        <component :is="link.url ? Link : 'span'" v-for="(link, i) in data.links" :key="i" :href="link.url || undefined"
            class="grid h-10 min-w-10 place-items-center rounded-full px-3 text-sm font-semibold"
            :class="link.active ? 'bg-deep text-white' : link.url ? 'bg-white hover:bg-soft' : 'text-quiet opacity-60'">{{ text(link.label) }}</component>
    </nav>
</template>
