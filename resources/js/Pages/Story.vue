<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { HandHeart, Info, Store } from '@lucide/vue';
import { computed } from 'vue';
import FeatureBlock from '@/Components/FeatureBlock.vue';
import RichText from '@/Components/RichText.vue';
import SmartImage from '@/Components/SmartImage.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';

// Our story: an introduction, then each "## " heading as a picture and text block.
const props = defineProps({ page: Object, photos: Array });
const parts = computed(() => {
    const [intro, ...rest] = `\n${(props.page.body || '').replace(/\r\n/g, '\n')}`.split(/\n##\s+/);
    return {
        intro: intro.trim(),
        sections: rest.map((block) => {
            const [title, ...lines] = block.split('\n');
            return { title: title.trim(), body: lines.join('\n').trim() };
        }),
    };
});
const picture = (i) => (props.photos?.length ? props.photos[i % props.photos.length].image : `/images/hero-${(i % 3) + 1}.svg`);
</script>

<template>
    <Head :title="page.title" />
    <div class="bg-canvas pb-8 lg:m-3 lg:mb-0">
        <header class="wrap pt-10 lg:min-h-[30rem] lg:pt-24 lg:!pl-44">
            <p class="eyebrow flex items-center gap-3"><Info class="size-5 text-clay" aria-hidden="true" />About the market</p>
            <h1 class="mt-3 text-4xl uppercase sm:text-6xl">{{ page.title }}</h1>
            <p v-if="page.summary" class="mt-6 max-w-3xl font-display text-xl leading-relaxed sm:text-2xl">{{ page.summary }}</p>
            <RichText v-if="parts.intro" :text="parts.intro" class="mt-6" />
        </header>
        <div class="wrap"><SmartImage :src="page.image || picture(0)" :alt="page.title" class="mt-6 aspect-[16/9] lg:aspect-[21/9]" /></div>
        <FeatureBlock v-for="(s, i) in parts.sections" :key="s.title" :image="picture(i + 1)" :alt="s.title" :reverse="i % 2 === 1" white>
            <h2 class="mb-4 text-2xl sm:text-3xl">{{ s.title }}</h2>
            <RichText :text="s.body" />
        </FeatureBlock>
        <div class="wrap flex flex-wrap justify-center gap-3 pt-6">
            <Link href="/traders" class="btn"><Store class="size-4" aria-hidden="true" />Meet the traders</Link>
            <Link href="/charities-we-support" class="btn btn-line"><HandHeart class="size-4" aria-hidden="true" />Charities we support</Link>
        </div>
    </div>
    <SubscribeBand gold title="Join our community" />
</template>
