<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Check, Images } from '@lucide/vue';
import AdSlot from '@/Components/AdSlot.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PageHead from '@/Components/PageHead.vue';
import Pagination from '@/Components/Pagination.vue';
import PhotoGrid from '@/Components/PhotoGrid.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';

defineProps({ album: String, albums: Array, photos: Object });
</script>

<template>
    <Head title="Gallery" />
    <PageHead title="Gallery" eyebrow="In pictures" intro="Sundays at the market, in pictures." :icon="Images" :image="photos.data.find((p) => p.image)?.image" :art="1">
        <nav v-if="albums.length" class="mt-6 flex flex-wrap gap-px" aria-label="Albums">
            <Link v-for="[value, name, href] in [['', 'All photos', '/gallery'], ...albums.map((a) => [a, a, `/gallery?album=${encodeURIComponent(a)}`])]" :key="href" :href="href" class="chip" :aria-current="album === value ? 'true' : undefined">
                {{ name }}<span class="chip-radio" aria-hidden="true"><Check class="size-3" :class="album !== value && 'opacity-0'" /></span>
            </Link>
        </nav>
    </PageHead>
    <div class="wrap relative z-10 pt-8 pb-6 lg:-mt-16 lg:pt-0">
        <PhotoGrid v-if="photos.data.length" :key="album + photos.current_page" :photos="photos.data" />
        <EmptyState v-else text="Photos will be added soon." />
        <Pagination :data="photos" />
    </div>
    <AdSlot placement="directory" />
    <SubscribeBand />
</template>
