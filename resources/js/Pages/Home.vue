<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, Car, Newspaper, Package, Percent, Store, Tent } from '@lucide/vue';
import { computed } from 'vue';
import AdSlot from '@/Components/AdSlot.vue';
import CtaBlock from '@/Components/CtaBlock.vue';
import EmptyState from '@/Components/EmptyState.vue';
import EventCard from '@/Components/EventCard.vue';
import HeroSlider from '@/Components/HeroSlider.vue';
import PostCard from '@/Components/PostCard.vue';
import ProductCard from '@/Components/ProductCard.vue';
import Section from '@/Components/Section.vue';
import SmartImage from '@/Components/SmartImage.vue';
import SpecialCard from '@/Components/SpecialCard.vue';
import StoreCard from '@/Components/StoreCard.vue';
import { date, useSite } from '@/lib';

const props = defineProps({ slides: Array, nextMarket: Object, events: Array, specials: Array, stores: Array, products: Array, posts: Array, photo: String });
const site = useSite();

// A short mix of offers, traders and the next event for the column beside the slideshow.
const picks = computed(() => {
    const offers = props.specials.slice(0, 2).map((s) => ({ eyebrow: 'On special', name: s.store.name, image: s.image, icon: Percent, href: `/traders/${s.store.slug}` }));
    const traders = props.stores.filter((s) => !offers.some((o) => o.name === s.name)).slice(0, 2).map((s) => ({ eyebrow: s.category, name: s.name, image: s.logo || s.cover, icon: Store, href: `/traders/${s.slug}` }));
    const events = props.events.slice(0, 1).map((e) => ({ eyebrow: date(e.starts_at, { day: 'numeric', month: 'long' }), name: e.title, image: e.image, icon: CalendarDays, href: `/events/${e.slug}` }));
    return [...events, ...offers, ...traders].slice(0, 5);
});
const featurePhoto = computed(() => props.photo || props.events.find((e) => e.image)?.image || '/images/hero-2.svg');
</script>

<template>
    <Head />
    <HeroSlider :slides="slides" :next-market="nextMarket">
        <template #aside>
            <aside v-if="picks.length" class="min-w-0 px-4 pt-8 lg:px-3 lg:pt-4" aria-labelledby="picks-title">
                <h2 id="picks-title" class="eyebrow mb-4 text-center font-sans !font-bold">Our picks this week</h2>
                <ul class="scroll-x flex gap-4 pb-1 lg:flex-col lg:gap-3">
                    <li v-for="pick in picks" :key="pick.href + pick.name" class="w-28 shrink-0 lg:w-auto">
                        <Link :href="pick.href" class="group grid justify-items-center gap-1 text-center">
                            <SmartImage :src="pick.image" :alt="pick.name" :icon="pick.icon" class="size-16 rounded-full ring-1 ring-soft transition group-hover:ring-4 group-hover:ring-sun xl:size-[4.5rem]" />
                            <span class="eyebrow !text-[0.5625rem] !tracking-[0.18em]">{{ pick.eyebrow }}</span>
                            <span class="text-xs leading-snug font-bold">{{ pick.name }}</span>
                        </Link>
                    </li>
                </ul>
            </aside>
        </template>
    </HeroSlider>

    <section class="relative z-10 pt-8 lg:pt-0" aria-labelledby="sunday-title">
        <div class="wrap grid items-start lg:grid-cols-2">
            <div class="relative z-10 lg:-mt-16">
                <span class="absolute -bottom-4 -left-2 size-24 bg-clay lg:-left-4" aria-hidden="true"></span>
                <div class="relative bg-canvas/95 p-6 sm:p-10">
                    <p class="eyebrow">{{ nextMarket ? 'This Sunday' : 'Every Sunday' }}</p>
                    <h2 id="sunday-title" class="mt-3 text-3xl uppercase sm:text-4xl">{{ nextMarket ? date(nextMarket.date, { weekday: 'long', day: 'numeric', month: 'long' }) : 'Meet us on the rooftop' }}</h2>
                    <p class="mt-4">{{ site.hours }}. {{ site.address }}.</p>
                    <p v-if="nextMarket?.has_boot_sale" class="mt-3 inline-flex items-center gap-2 bg-sun px-3 py-1.5 text-sm font-bold"><Car class="size-4" aria-hidden="true" />Car boot sale on this day</p>
                    <p v-if="nextMarket?.notes" class="mt-3">{{ nextMarket.notes }}</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <Link href="/the-market" class="btn btn-line !border-clay !text-clay hover:!bg-clay hover:!text-white">Plan your visit</Link>
                        <Link href="/getting-here" class="btn btn-line !border-transparent">Getting here</Link>
                    </div>
                </div>
            </div>
            <SmartImage :src="featurePhoto" alt="At the market" class="mt-8 aspect-[3/2] lg:mt-10 lg:mr-4" />
        </div>
    </section>

    <AdSlot placement="home_top" />
    <Section title="What's on" :icon="CalendarDays" href="/events" link-text="See more events">
        <div v-if="events.length" class="grid-cards"><EventCard v-for="e in events" :key="e.id" :event="e" /></div>
        <EmptyState v-else text="No events listed yet. The market runs every Sunday." />
    </Section>
    <Section v-if="specials.length" title="Specials this week" :icon="Percent" href="/specials" link-text="All specials">
        <div class="grid-cards"><SpecialCard v-for="s in specials" :key="s.id" :special="s" /></div>
    </Section>
    <Section title="Traders to visit" :icon="Store" href="/traders" link-text="All traders">
        <div v-if="stores.length" class="grid-cards"><StoreCard v-for="s in stores" :key="s.id" :store="s" /></div>
        <EmptyState v-else text="Trader stores will appear here as they join." />
    </Section>
    <AdSlot placement="home_middle" />
    <Section v-if="products.length" title="Fresh on the stalls" :icon="Package" href="/shop" link-text="Shop everything">
        <div class="grid-products"><ProductCard v-for="p in products" :key="p.id" :product="p" /></div>
    </Section>
    <CtaBlock eyebrow="Trading for change" title="Interested in trading at the market?" text="Apply for a stall, or clear out the garage at the car boot sale." :icon="Tent">
        <Link href="/new-traders" class="btn">Become a trader</Link>
        <Link href="/car-boot-sale" class="btn btn-line">Car boot sale</Link>
    </CtaBlock>
    <Section title="Market news" :icon="Newspaper" href="/news" link-text="All news" band>
        <div v-if="posts.length" class="stagger"><PostCard v-for="p in posts" :key="p.id" :post="p" /></div>
        <EmptyState v-else text="News is on its way." />
    </Section>
</template>
