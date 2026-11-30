<script setup>
import { Link } from '@inertiajs/vue3';
import { Newspaper } from '@lucide/vue';
import { date } from '@/lib';
import SmartImage from './SmartImage.vue';

defineProps({ post: Object });
</script>

<template>
    <Link :href="`/news/${post.slug}`" class="group flex flex-col bg-white">
        <SmartImage :src="post.image" :alt="post.title" :icon="Newspaper" class="aspect-[3/2]" />
        <div class="flex grow flex-col items-start p-4 sm:p-5">
            <p class="eyebrow !text-[0.625rem]">{{ post.category }} · {{ date(post.date, { day: 'numeric', month: 'short' }) }}</p>
            <h3 class="mt-2 text-xl">{{ post.title }}</h3>
            <p v-if="post.excerpt" class="mt-2 line-clamp-4 text-sm text-quiet">{{ post.excerpt }}</p>
            <span class="mark mt-4 group-hover:decoration-clay">Read article</span>
        </div>
    </Link>
</template>
