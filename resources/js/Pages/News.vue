<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Newspaper } from '@lucide/vue';
import AdSlot from '@/Components/AdSlot.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Filters from '@/Components/Filters.vue';
import PageHead from '@/Components/PageHead.vue';
import PostCard from '@/Components/PostCard.vue';
import ShowAll from '@/Components/ShowAll.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';

defineProps({ filters: Object, posts: Object });
</script>

<template>
    <Head title="News" />
    <PageHead title="Market news" eyebrow="From the stalls" intro="Stories from the stalls, event updates and community news." :icon="Newspaper" :image="posts.data.find((p) => p.image)?.image" :art="2">
        <Filters url="/news" :filters="{ q: filters.q }" placeholder="Search news" />
    </PageHead>
    <div class="wrap relative z-10 pt-8 pb-6 lg:-mt-16 lg:pt-0">
        <div v-if="posts.data.length" class="grid-cards"><PostCard v-for="p in posts.data" :key="p.id" :post="p" /></div>
        <EmptyState v-else text="No stories found.">
            <Link href="/news" class="btn btn-sm">Show all news</Link>
        </EmptyState>
        <ShowAll :data="posts" />
    </div>
    <AdSlot placement="directory" />
    <SubscribeBand title="Never miss a story" />
</template>
