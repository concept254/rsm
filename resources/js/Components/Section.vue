<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ title: String, icon: { type: [Object, Function], default: null }, href: String, linkText: String, band: Boolean });
</script>

<template>
    <section class="py-10 lg:py-14" :class="band && 'bg-soft'">
        <div class="wrap">
            <h2 class="mb-6 flex items-center gap-3 text-3xl lg:text-4xl"><component :is="icon" v-if="icon" class="size-7 shrink-0 text-clay" :stroke-width="1.5" aria-hidden="true" />{{ title }}</h2>
            <slot />
            <div v-if="href" class="mt-10 text-center"><Link :href="href" class="btn btn-sun !min-w-56">{{ linkText }}</Link></div>
        </div>
    </section>
</template>
