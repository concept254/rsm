<script setup>
import { Plus } from '@lucide/vue';
import RichText from './RichText.vue';

defineProps({ items: Array });
</script>

<template>
    <div class="border-t border-ink/15">
        <details v-for="item in items" :key="item.title" class="group border-b border-ink/15">
            <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-4 py-3 hover:text-clay [&::-webkit-details-marker]:hidden">
                <h2 class="text-lg">{{ item.title }}</h2>
                <Plus class="size-6 shrink-0 text-clay transition-transform group-open:rotate-45" :stroke-width="1.5" aria-hidden="true" />
            </summary>
            <RichText :text="item.body" class="pb-3" />
        </details>
    </div>
</template>
