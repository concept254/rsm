<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, Newspaper, Package, Percent, Search, Store } from '@lucide/vue';
import { computed } from 'vue';
import EmptyState from '@/Components/EmptyState.vue';
import EventCard from '@/Components/EventCard.vue';
import Filters from '@/Components/Filters.vue';
import PageHead from '@/Components/PageHead.vue';
import PostCard from '@/Components/PostCard.vue';
import ProductCard from '@/Components/ProductCard.vue';
import Section from '@/Components/Section.vue';
import SpecialCard from '@/Components/SpecialCard.vue';
import StoreCard from '@/Components/StoreCard.vue';

const props = defineProps({ q: String, results: Object });
const total = computed(() => Object.values(props.results).reduce((sum, list) => sum + list.length, 0));
</script>

<template>
    <Head title="Search" />
    <PageHead :title="q ? `Results for “${q}”` : 'Search'" eyebrow="Search the market" :intro="q.length > 1 ? `${total} ${total === 1 ? 'result' : 'results'}` : undefined" :icon="Search" :art="2">
        <Filters url="/search" :filters="{ q }" placeholder="Search traders, products, news and events" />
    </PageHead>
    <div v-if="!total" class="wrap py-10">
        <EmptyState :text="q.length < 2 ? 'Type at least two letters to search.' : 'Nothing found. Try a shorter or different word.'">
            <Link href="/traders" class="btn btn-sm">Browse traders</Link>
        </EmptyState>
    </div>
    <Section v-if="results.stores.length" title="Traders" :icon="Store">
        <div class="grid-cards"><StoreCard v-for="s in results.stores" :key="s.id" :store="s" /></div>
    </Section>
    <Section v-if="results.products.length" title="Products" :icon="Package">
        <div class="grid-products"><ProductCard v-for="p in results.products" :key="p.id" :product="p" /></div>
    </Section>
    <Section v-if="results.specials.length" title="Specials" :icon="Percent">
        <div class="grid-cards"><SpecialCard v-for="s in results.specials" :key="s.id" :special="s" /></div>
    </Section>
    <Section v-if="results.events.length" title="Events" :icon="CalendarDays">
        <div class="grid-cards"><EventCard v-for="e in results.events" :key="e.id" :event="e" /></div>
    </Section>
    <Section v-if="results.posts.length" title="News" :icon="Newspaper" band>
        <div class="stagger"><PostCard v-for="p in results.posts" :key="p.id" :post="p" /></div>
    </Section>
</template>
