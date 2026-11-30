<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import SmartImage from './SmartImage.vue';

// The featured column inside a photo header: one item at a time, with arrows.
const props = defineProps({ items: Array, label: String });
const index = ref(0);
const item = computed(() => props.items[index.value] ?? props.items[0]);
watch(() => props.items.length, () => (index.value = 0));
const move = (by) => (index.value = (index.value + by + props.items.length) % props.items.length);
</script>

<template>
    <div v-if="item" class="mx-auto flex h-full max-w-sm flex-col sm:mx-0" :aria-label="label" role="group">
        <p class="mb-3 text-xs font-bold tracking-[0.28em] text-sun uppercase">{{ label }}</p>
        <SmartImage :key="item.href + item.title" :src="item.image" :alt="item.title" :icon="item.icon" class="aspect-[4/3] w-full" />
        <div aria-live="polite">
            <p v-if="item.eyebrow" class="mt-4 text-xs font-bold tracking-[0.2em] text-white/70 uppercase">{{ item.eyebrow }}</p>
            <h2 class="mt-2 text-xl">{{ item.title }}</h2>
            <p v-if="item.text" class="mt-2 line-clamp-4 text-sm text-white/85">{{ item.text }}</p>
            <Link :href="item.href" class="mark mt-3 inline-block">{{ item.linkText }}</Link>
        </div>
        <div v-if="items.length > 1" class="mt-auto flex items-center justify-between pt-6">
            <p class="text-xs font-bold tracking-[0.2em] uppercase">{{ index + 1 }} of {{ items.length }}</p>
            <div class="flex">
                <button type="button" class="grid size-12 place-items-center bg-black text-sun hover:bg-brand" aria-label="Previous" @click="move(-1)"><ArrowLeft class="size-5" /></button>
                <button type="button" class="grid size-12 place-items-center bg-black text-sun hover:bg-brand" aria-label="Next" @click="move(1)"><ArrowRight class="size-5" /></button>
            </div>
        </div>
    </div>
</template>
