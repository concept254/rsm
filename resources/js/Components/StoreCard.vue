<script setup>
import { Link } from '@inertiajs/vue3';
import { Store } from '@lucide/vue';
import SmartImage from './SmartImage.vue';
import StoreBadge from './StoreBadge.vue';

defineProps({ store: Object });
</script>

<template>
    <Link :href="`/traders/${store.slug}`" class="group flex flex-col bg-white">
        <div class="relative">
            <SmartImage :src="store.cover || store.logo" :alt="store.name" :icon="Store" class="aspect-[4/3]" />
            <span v-if="store.specials_count" class="tag !top-auto bottom-0">{{ store.specials_count }} {{ store.specials_count === 1 ? 'offer' : 'offers' }}</span>
            <StoreBadge :store="store" class="absolute right-3 -bottom-7 size-16" />
        </div>
        <div class="flex grow flex-col items-start px-4 pt-9 pb-3">
            <p class="eyebrow !text-[0.625rem]">{{ store.category }}</p>
            <h3 class="mt-1 text-xl">{{ store.name }}</h3>
            <p v-if="store.tagline" class="mt-2 line-clamp-3 text-sm text-quiet">{{ store.tagline }}</p>
            <span class="mark mt-3 group-hover:decoration-clay">View store</span>
        </div>
    </Link>
</template>
