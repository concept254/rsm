<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Percent } from '@lucide/vue';
import AdSlot from '@/Components/AdSlot.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PageHead from '@/Components/PageHead.vue';
import SpecialCard from '@/Components/SpecialCard.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';

defineProps({ specials: Array });
</script>

<template>
    <Head title="Specials" />
    <PageHead title="Specials" eyebrow="For a limited time" intro="Offers from our traders, running right now." :icon="Percent" :image="specials.find((s) => s.image)?.image" :art="3" />
    <div class="wrap relative z-10 pt-8 pb-6 lg:-mt-16 lg:pt-0">
        <div v-if="specials.length" class="grid-cards"><SpecialCard v-for="s in specials" :key="s.id" :special="s" /></div>
        <EmptyState v-else text="No specials are running at the moment.">
            <Link href="/shop" class="btn btn-sm">Browse the shop</Link>
        </EmptyState>
    </div>
    <AdSlot placement="directory" />
    <SubscribeBand title="Never miss a special" text="Get new offers from our traders by email." />
</template>
