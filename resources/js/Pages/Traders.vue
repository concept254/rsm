<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Store } from '@lucide/vue';
import { computed } from 'vue';
import AdSlot from '@/Components/AdSlot.vue';
import EmptyState from '@/Components/EmptyState.vue';
import FeaturePanel from '@/Components/FeaturePanel.vue';
import Filters from '@/Components/Filters.vue';
import PageHead from '@/Components/PageHead.vue';
import ShowAll from '@/Components/ShowAll.vue';
import StoreCard from '@/Components/StoreCard.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';

const props = defineProps({ filters: Object, stores: Object, featured: Array });
const panel = computed(() => (props.featured || []).map((s) => ({ eyebrow: s.category, title: s.name, text: s.tagline, image: s.cover || s.logo, icon: Store, href: `/traders/${s.slug}`, linkText: 'View store' })));
</script>

<template>
    <Head title="Traders" />
    <PageHead title="Traders" eyebrow="Meet the makers" intro="Find makers, food stalls and collectors who trade at the market." :icon="Store" :image="featured?.find((s) => s.cover)?.cover" :art="1">
        <Filters url="/traders" :filters="filters" categories placeholder="Search traders" />
        <template v-if="panel.length" #aside><FeaturePanel :items="panel" label="Featured traders" /></template>
    </PageHead>
    <div class="wrap relative z-10 pt-8 pb-6 lg:-mt-16 lg:pt-0">
        <div v-if="stores.data.length" class="grid-cards"><StoreCard v-for="s in stores.data" :key="s.id" :store="s" /></div>
        <EmptyState v-else text="No traders match your search.">
            <Link href="/traders" class="btn btn-sm">Show all traders</Link>
        </EmptyState>
        <ShowAll :data="stores" />
    </div>
    <AdSlot placement="directory" />
    <SubscribeBand />
</template>
