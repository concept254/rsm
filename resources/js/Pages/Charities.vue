<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Globe, HandHeart, Mail } from '@lucide/vue';
import CtaBlock from '@/Components/CtaBlock.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PageHead from '@/Components/PageHead.vue';
import RichText from '@/Components/RichText.vue';
import SmartImage from '@/Components/SmartImage.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';

defineProps({ page: Object, charities: Array });
</script>

<template>
    <Head title="Charities we support" />
    <PageHead :title="page?.title || 'Charities we support'" eyebrow="Trading for change" :intro="page?.summary" :icon="HandHeart" :art="1" />
    <div class="wrap relative z-10 pt-8 pb-6 lg:-mt-16 lg:pt-0">
        <ul v-if="charities.length" class="grid-cards">
            <li v-for="c in charities" :key="c.id" class="flex flex-col bg-white">
                <SmartImage :src="c.logo" :alt="c.name" :icon="HandHeart" contain class="aspect-[3/2]" />
                <div class="flex grow flex-col items-start gap-2 px-4 pt-5 pb-3">
                    <h2 class="text-xl">{{ c.name }}</h2>
                    <p class="text-sm text-quiet">{{ c.summary }}</p>
                    <div class="mt-auto flex flex-wrap gap-5 pt-2">
                        <a v-if="c.website" :href="c.website" target="_blank" rel="noopener" class="mark flex items-center gap-1.5"><Globe class="size-4" />Visit website</a>
                        <a v-if="c.email" :href="`mailto:${c.email}`" class="mark flex items-center gap-1.5"><Mail class="size-4" />Email</a>
                    </div>
                </div>
            </li>
        </ul>
        <EmptyState v-else text="Our charity partners will be listed here." />
        <RichText v-if="page?.body" :text="page.body" class="mx-auto mt-10 text-center" />
    </div>
    <CtaBlock eyebrow="Support our charities" title="Would your cause like space at the market?" :icon="HandHeart">
        <Link href="/contact?topic=Charities" class="btn">Get in touch</Link>
    </CtaBlock>
    <SubscribeBand />
</template>
