<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, Car, Clock, MapPin, Newspaper, Store, Tent, Utensils } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import AdSlot from '@/Components/AdSlot.vue';
import Carousel from '@/Components/Carousel.vue';
import CtaBlock from '@/Components/CtaBlock.vue';
import EventCard from '@/Components/EventCard.vue';
import FeatureBlock from '@/Components/FeatureBlock.vue';
import PostCard from '@/Components/PostCard.vue';
import RichText from '@/Components/RichText.vue';
import Section from '@/Components/Section.vue';
import SmartImage from '@/Components/SmartImage.vue';
import StoreCard from '@/Components/StoreCard.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';
import { date, useSite } from '@/lib';

// The Market, Food, Car Boot Sale and New traders.
const props = defineProps({ page: Object, stores: Array, events: Array, dates: Array, cta: Object, nextMarket: Object, photos: Array, posts: Array });
const site = useSite();
const kinds = {
    'the-market': ['Every Sunday in Rosebank', MapPin, 1],
    'food-and-entertainment': ['Eat, drink and stay a while', Utensils, 3],
    'car-boot-sale': ['Sell from your car', Car, 2],
    'new-traders': ['Join the market', Tent, 1],
};
const kind = computed(() => kinds[props.page.slug] || ['Rosebank Sunday Market', Store, 1]);
const failed = ref(false);
watch(() => props.page.slug, () => (failed.value = false));
const photo = computed(() => (props.page.image && !failed.value ? props.page.image : `/images/hero-${kind.value[2]}.svg`));

// The opening paragraph is set large, like a magazine lead.
const parts = computed(() => {
    const text = (props.page.body || '').replace(/\r\n/g, '\n').trim();
    const [first, ...rest] = text.split(/\n\s*\n/);
    return /^(#|-|\d+\.)/.test(first) ? { lead: '', body: text } : { lead: first, body: rest.join('\n\n') };
});
const picture = (i) => props.photos?.[i]?.image;
</script>

<template>
    <Head :title="page.title" />
    <header class="relative lg:m-3 lg:mb-0">
        <div class="relative isolate h-64 bg-brand sm:h-80 lg:h-[36rem]">
            <img :src="photo" alt="" class="absolute inset-0 h-full w-full object-cover" @error="failed = true" />
        </div>
        <div class="on-dark relative mx-3 -mt-12 bg-deep/95 p-6 text-white sm:p-10 lg:absolute lg:top-14 lg:right-0 lg:m-0 lg:w-[34rem] xl:w-[40rem]">
            <p class="flex items-center gap-3 text-xs font-bold tracking-[0.28em] text-sun uppercase"><component :is="kind[1]" class="size-5 shrink-0" aria-hidden="true" />{{ kind[0] }}</p>
            <h1 class="mt-3 text-[clamp(1.875rem,8vw,3rem)] leading-[1.08] uppercase [overflow-wrap:anywhere] xl:text-5xl">{{ page.title }}</h1>
            <p v-if="page.summary" class="mt-4 text-lg text-white/90">{{ page.summary }}</p>
            <Link v-if="cta" :href="cta.url" class="btn btn-sun mt-6">{{ cta.label }}</Link>
        </div>
    </header>

    <div class="wrap relative z-10 lg:-mt-16">
        <dl class="mx-3 grid max-w-3xl gap-6 bg-clay p-6 text-white sm:mx-0 sm:grid-cols-3 sm:p-8">
            <div>
                <dt class="flex items-center gap-2 text-xs font-bold tracking-[0.2em] uppercase"><Clock class="size-4" aria-hidden="true" />Trading hours</dt>
                <dd class="mt-2 font-display">{{ site.hours }}</dd>
            </div>
            <div>
                <dt class="flex items-center gap-2 text-xs font-bold tracking-[0.2em] uppercase"><component :is="dates ? Car : CalendarDays" class="size-4" aria-hidden="true" />{{ dates ? 'Next boot sales' : 'Next market' }}</dt>
                <dd class="mt-2 font-display">
                    <template v-if="dates">
                        <span v-for="d in dates.slice(0, 3)" :key="d" class="block">{{ date(d, { day: 'numeric', month: 'long' }) }}</span>
                        <span v-if="!dates.length">Dates to be announced</span>
                    </template>
                    <template v-else>{{ nextMarket ? date(nextMarket.date, { weekday: 'long', day: 'numeric', month: 'long' }) : 'Every Sunday' }}</template>
                </dd>
            </div>
            <div>
                <dt class="flex items-center gap-2 text-xs font-bold tracking-[0.2em] uppercase"><MapPin class="size-4" aria-hidden="true" />Location</dt>
                <dd class="mt-2 text-sm">{{ site.address }}<br /><Link href="/getting-here" class="mt-1 inline-block font-bold underline decoration-sun decoration-4 underline-offset-4">Getting here</Link></dd>
            </div>
        </dl>
    </div>

    <div class="wrap grid gap-10 py-10 lg:grid-cols-[1fr_18rem] lg:py-14">
        <div class="min-w-0">
            <p v-if="parts.lead" class="mb-6 font-display text-xl leading-relaxed sm:text-2xl">{{ parts.lead }}</p>
            <RichText :text="parts.body" />
        </div>
        <aside class="grid content-start gap-4"><AdSlot placement="sidebar" tall /></aside>
    </div>

    <template v-if="page.slug === 'the-market'">
        <FeatureBlock :image="stores?.[0]?.cover || picture(0)" alt="Traders at the market" :icon="Store">
            <h2 class="text-2xl sm:text-3xl">Meet our traders</h2>
            <p class="mt-4">Craft, art, antiques, collectables, fashion and food. Each trader has a page here with their story, products and photos.</p>
            <Link href="/traders" class="btn btn-line mt-6">See all traders</Link>
        </FeatureBlock>
        <FeatureBlock :image="stores?.[1]?.cover || picture(1)" alt="Food at the market" :icon="Utensils" reverse>
            <h2 class="text-2xl sm:text-3xl">Eat, drink and listen</h2>
            <p class="mt-4">Food traders serve through the day. Check what's on for performances and special Sundays.</p>
            <Link href="/food-and-entertainment" class="btn btn-line mt-6">Eat and drink</Link>
        </FeatureBlock>
        <section v-if="photos?.length" class="wrap py-8" aria-labelledby="photos-title">
            <h2 id="photos-title" class="mb-6 text-3xl">Around the market</h2>
            <Carousel :count="photos.length" label="Market photos">
                <li v-for="p in photos" :key="p.id" class="w-[85%] sm:w-[60%]"><SmartImage :src="p.image" :alt="p.caption || 'At the market'" class="aspect-[3/2]" /></li>
            </Carousel>
            <p class="mt-4 text-center"><Link href="/gallery" class="mark">Open the gallery</Link></p>
        </section>
    </template>

    <Section v-if="stores?.length && page.slug === 'food-and-entertainment'" title="Food traders" :icon="Store" href="/traders?category=Food%20%26%20Drink" link-text="All food traders">
        <div class="grid-cards"><StoreCard v-for="s in stores" :key="s.id" :store="s" /></div>
    </Section>
    <Section v-if="events?.length" title="Entertainment and events" :icon="CalendarDays" href="/events" link-text="See what's on">
        <div class="grid-cards"><EventCard v-for="e in events" :key="e.id" :event="e" /></div>
    </Section>

    <CtaBlock v-if="page.slug === 'car-boot-sale'" eyebrow="Car boot sale" title="Ready to clear out the garage?" text="Choose a boot sale Sunday and request your bay online." :icon="Car">
        <Link href="/bookings" class="btn">Book a bay</Link>
        <Link href="/faqs" class="btn btn-line">Read the FAQs</Link>
    </CtaBlock>
    <CtaBlock v-else eyebrow="Trading for change" :title="page.slug === 'new-traders' ? 'Start your application' : 'Interested in becoming a trader?'" text="Tell us about your goods and the market team will review your application." :icon="Tent">
        <Link href="/apply" class="btn">Apply to trade</Link>
        <Link :href="page.slug === 'new-traders' ? '/contact?topic=Trading at the market' : '/new-traders'" class="btn btn-line">{{ page.slug === 'new-traders' ? 'Ask a question' : 'How it works' }}</Link>
    </CtaBlock>

    <Section v-if="posts?.length" title="You may also like" :icon="Newspaper" href="/news" link-text="More news" band>
        <div class="stagger"><PostCard v-for="p in posts" :key="p.id" :post="p" /></div>
    </Section>
    <SubscribeBand />
</template>
