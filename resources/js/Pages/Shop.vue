<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Percent, ShoppingBag } from '@lucide/vue';
import { computed } from 'vue';
import AdSlot from '@/Components/AdSlot.vue';
import EmptyState from '@/Components/EmptyState.vue';
import FeaturePanel from '@/Components/FeaturePanel.vue';
import Filters from '@/Components/Filters.vue';
import PageHead from '@/Components/PageHead.vue';
import ProductCard from '@/Components/ProductCard.vue';
import ShowAll from '@/Components/ShowAll.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';
import { money } from '@/lib';

const props = defineProps({ filters: Object, products: Object, featured: Array });
const panel = computed(() => (props.featured || []).map((s) => ({
    eyebrow: s.store.name, title: s.title, text: [s.special_price_cents ? `Now ${money(s.special_price_cents)}.` : '', s.description].filter(Boolean).join(' '),
    image: s.image, icon: Percent, href: s.product_slug ? `/shop/${s.product_slug}` : `/traders/${s.store.slug}`, linkText: 'View offer',
})));
</script>

<template>
    <Head title="Shop" />
    <PageHead title="Shopping" eyebrow="Order online, collect Sunday" intro="Order from our traders online, then collect and pay at the market on Sunday." :icon="ShoppingBag" :image="products.data.find((p) => p.image)?.image" :art="2">
        <Filters url="/shop" :filters="filters" categories sorting placeholder="Search products" />
        <template v-if="panel.length" #aside><FeaturePanel :items="panel" label="On special" /></template>
    </PageHead>
    <div class="wrap relative z-10 pt-8 pb-6 lg:-mt-16 lg:pt-0">
        <div v-if="products.data.length" class="grid-products"><ProductCard v-for="p in products.data" :key="p.id" :product="p" /></div>
        <EmptyState v-else text="No products match your search.">
            <Link href="/shop" class="btn btn-sm">Show all products</Link>
        </EmptyState>
        <ShowAll :data="products" />
    </div>
    <AdSlot placement="directory" />
    <SubscribeBand title="Never miss a special" text="Get new offers from our traders by email." />
</template>
