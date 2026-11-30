<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';

defineProps({ label: String, value: [String, Number], href: String, icon: { type: [Object, Function], default: null }, highlight: Boolean });
</script>

<template>
    <component :is="href ? Link : 'div'" :href="href" class="group relative flex min-h-32 flex-col justify-between gap-3 p-5 transition-shadow" :class="[highlight ? 'bg-sun text-deep' : 'bg-white', href && 'hover:shadow-lg']">
        <span class="flex items-start justify-between gap-3">
            <span class="eyebrow !text-[0.625rem] !leading-relaxed !tracking-[0.2em]" :class="highlight && '!text-ink'">{{ label }}</span>
            <span class="grid size-10 shrink-0 place-items-center rounded-full" :class="highlight ? 'bg-deep text-sun' : 'bg-canvas text-clay'"><component :is="icon" class="size-5" :stroke-width="1.6" aria-hidden="true" /></span>
        </span>
        <span class="flex items-end justify-between gap-2">
            <strong class="font-display text-3xl leading-none font-normal break-all">{{ value }}</strong>
            <ArrowRight v-if="href" class="size-5 shrink-0 opacity-40 transition group-hover:translate-x-1 group-hover:opacity-100" aria-hidden="true" />
        </span>
    </component>
</template>
