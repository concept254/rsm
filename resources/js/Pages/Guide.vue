<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { CircleHelp, FileText, MapPin, Navigation, ShieldCheck } from '@lucide/vue';
import { computed, ref } from 'vue';
import Accordion from '@/Components/Accordion.vue';
import CtaBlock from '@/Components/CtaBlock.vue';
import RichText from '@/Components/RichText.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';
import { useSite } from '@/lib';

// FAQs and Getting here open and close by heading. Privacy and Terms read straight through.
const props = defineProps({ page: Object });
const site = useSite();
const kinds = {
    faqs: ['Good to know', CircleHelp],
    'getting-here': ['Plan your visit', MapPin],
    'privacy-policy': ['Your information', ShieldCheck],
    terms: ['The small print', FileText],
};
const kind = computed(() => kinds[props.page.slug] || ['Rosebank Sunday Market', FileText]);
const folding = computed(() => ['faqs', 'getting-here'].includes(props.page.slug));
const parts = computed(() => {
    const [intro, ...rest] = `\n${(props.page.body || '').replace(/\r\n/g, '\n')}`.split(/\n##\s+/);
    return {
        intro: intro.trim(),
        items: rest.map((block) => {
            const [title, ...lines] = block.split('\n');
            return { title: title.trim(), body: lines.join('\n').trim() };
        }),
    };
});
const mapReady = ref(false);
const query = computed(() => encodeURIComponent(site.value.map_query || site.value.address || 'Rosebank Sunday Market'));
const directions = computed(() => `https://www.google.com/maps/dir/?api=1&destination=${query.value}`);
</script>

<template>
    <Head :title="page.title" />
    <header class="bg-linear-to-br from-brand to-deep text-white lg:m-3 lg:mb-0">
        <div class="on-dark wrap py-12 lg:flex lg:min-h-[36rem] lg:flex-col lg:justify-center lg:py-20 lg:!pl-44">
            <p class="flex items-center gap-3 text-xs font-bold tracking-[0.28em] text-sun uppercase"><component :is="kind[1]" class="size-5" aria-hidden="true" />{{ kind[0] }}</p>
            <h1 class="mt-4 text-[clamp(1.875rem,8.4vw,3rem)] leading-[1.05] uppercase [overflow-wrap:anywhere] xl:text-6xl">{{ page.title }}</h1>
            <p v-if="page.summary" class="mt-5 max-w-2xl font-display text-lg leading-relaxed text-white/90 sm:text-xl">{{ page.summary }}</p>
        </div>
    </header>
    <div class="wrap !max-w-4xl py-10 lg:py-14">
        <template v-if="folding">
            <RichText v-if="parts.intro" :text="parts.intro" class="mb-4" />
            <Accordion v-if="parts.items.length" :items="parts.items" />
        </template>
        <RichText v-else :text="page.body" class="mx-auto" />
    </div>
    <template v-if="page.slug === 'getting-here'">
        <div class="wrap">
            <div class="relative h-80 overflow-hidden bg-soft sm:h-[28rem]">
                <p v-if="!mapReady" class="absolute inset-0 grid place-items-center text-quiet" role="status">Loading map</p>
                <iframe :src="`https://maps.google.com/maps?q=${query}&z=16&output=embed`" title="Map to the market" class="relative h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" @load="mapReady = true"></iframe>
            </div>
        </div>
        <CtaBlock eyebrow="Directions" title="Find your way to the rooftop" :text="`${site.address}. ${site.hours}.`" :icon="Navigation">
            <a :href="directions" target="_blank" rel="noopener" class="btn">Get directions</a>
            <Link href="/contact" class="btn btn-line">Ask us</Link>
        </CtaBlock>
    </template>
    <CtaBlock v-else eyebrow="Still stuck?" title="Ask the market team" :icon="CircleHelp">
        <Link href="/contact" class="btn">Contact us</Link>
        <Link href="/getting-here" class="btn btn-line">Getting here</Link>
    </CtaBlock>
    <SubscribeBand gold />
</template>
