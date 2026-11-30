<script setup>
import { computed, ref, watch } from 'vue';

// The large photo header on listing pages. "compact" is the plain heading used on forms.
const props = defineProps({ title: String, intro: String, eyebrow: String, image: String, art: { type: Number, default: 1 }, icon: { type: [Object, Function], default: null }, compact: Boolean });
const failed = ref(false);
watch(() => props.image, () => (failed.value = false));
const source = computed(() => (props.image && !failed.value ? props.image : `/images/hero-${props.art}.svg`));
</script>

<template>
    <header v-if="compact" class="wrap pt-10 md:pt-14">
        <p v-if="eyebrow" class="eyebrow mb-2">{{ eyebrow }}</p>
        <h1 class="flex items-center gap-3 text-3xl md:text-4xl"><component :is="icon" v-if="icon" class="size-8 shrink-0 text-clay" aria-hidden="true" />{{ title }}</h1>
        <p v-if="intro" class="mt-2 max-w-2xl text-lg">{{ intro }}</p>
        <slot />
    </header>
    <header v-else class="relative isolate overflow-hidden bg-deep text-white lg:m-3 lg:mb-0">
        <img :src="source" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover" @error="failed = true" />
        <div class="absolute inset-0 -z-10 bg-linear-to-r from-black/85 via-black/70 to-black/45"></div>
        <div class="grid h-full" :class="$slots.aside && 'xl:grid-cols-[1fr_21rem]'">
            <div class="on-dark flex min-w-0 flex-col justify-center px-4 pt-12 pb-12 sm:px-8 lg:min-h-[38rem] lg:pt-16 lg:pb-28 lg:pl-44">
                <p v-if="eyebrow" class="mb-3 flex items-center gap-3 text-xs font-bold tracking-[0.28em] text-sun uppercase"><component :is="icon" v-if="icon" class="size-5 shrink-0" aria-hidden="true" />{{ eyebrow }}</p>
                <h1 class="text-[clamp(1.875rem,8.4vw,3rem)] leading-[1.05] uppercase [overflow-wrap:anywhere] xl:text-6xl">{{ title }}</h1>
                <p v-if="intro" class="mt-4 max-w-xl text-lg text-white/90">{{ intro }}</p>
                <slot />
            </div>
            <aside v-if="$slots.aside" class="on-dark bg-deep/95 p-5 sm:p-8 lg:pl-44 xl:pb-24 xl:pl-8"><slot name="aside" /></aside>
        </div>
    </header>
</template>
