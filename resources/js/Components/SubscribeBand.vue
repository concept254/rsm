<script setup>
import SubscribeForm from './SubscribeForm.vue';

// The newsletter block above the footer: pale on listing pages, gold on story pages.
defineProps({ title: { type: String, default: 'Never miss a Sunday' }, text: { type: String, default: 'Get event dates, new traders and food specials by email.' }, gold: Boolean });
</script>

<template>
    <section class="py-10 lg:py-16">
        <div class="wrap">
            <div class="grid items-center gap-6 p-6 sm:p-10 lg:grid-cols-[1fr_2fr] lg:gap-12 lg:p-14" :class="gold ? 'bg-sun' : 'bg-canvas'">
                <div>
                    <h2 class="text-2xl lg:text-3xl">{{ title }}</h2>
                    <p class="mt-3" :class="gold ? 'text-ink' : 'text-quiet'">{{ text }}</p>
                </div>
                <SubscribeForm tone="light" />
            </div>
        </div>
    </section>
</template>
