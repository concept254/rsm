<script setup>
import { Link } from '@inertiajs/vue3';
import { Percent } from '@lucide/vue';
import { date, money } from '@/lib';
import SmartImage from './SmartImage.vue';

defineProps({ special: Object });
</script>

<template>
    <Link :href="special.product_slug ? `/shop/${special.product_slug}` : `/traders/${special.store.slug}`" class="group flex flex-col bg-white">
        <div class="relative">
            <SmartImage :src="special.image" :alt="special.title" :icon="Percent" class="aspect-[4/3]" />
            <span v-if="special.special_price_cents" class="tag !text-sm !tracking-normal">{{ money(special.special_price_cents) }}</span>
            <span class="date-block absolute -bottom-6 left-3 !flex-col !items-center !gap-0 text-center">
                <span class="text-[0.5625rem] font-bold tracking-[0.18em] uppercase">Until</span>
                <strong class="font-display text-lg leading-tight font-normal">{{ date(special.ends_on, { day: 'numeric' }) }}</strong>
                <span class="text-[0.625rem] font-bold tracking-[0.12em] uppercase">{{ date(special.ends_on, { month: 'short' }) }}</span>
            </span>
        </div>
        <div class="flex grow flex-col items-start px-4 pt-3 pb-3">
            <p class="min-h-6 self-end pl-24 text-right text-xs">By <span class="font-bold underline">{{ special.store.name }}</span></p>
            <h3 class="mt-4 text-xl">{{ special.title }}</h3>
            <p v-if="special.description" class="mt-2 line-clamp-3 text-sm text-quiet">{{ special.description }}</p>
            <span class="mark mt-3 group-hover:decoration-clay">View offer</span>
        </div>
    </Link>
</template>
