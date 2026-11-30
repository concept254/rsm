<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Link2, MessageCircle, Newspaper } from '@lucide/vue';
import { ref } from 'vue';
import AdSlot from '@/Components/AdSlot.vue';
import PostCard from '@/Components/PostCard.vue';
import RichText from '@/Components/RichText.vue';
import Section from '@/Components/Section.vue';
import SmartImage from '@/Components/SmartImage.vue';
import SubscribeBand from '@/Components/SubscribeBand.vue';
import { date } from '@/lib';

const props = defineProps({ post: Object, more: Array });
const copied = ref(false);
const share = () => window.open(`https://wa.me/?text=${encodeURIComponent(`${props.post.title} ${window.location.href}`)}`, '_blank', 'noopener');
const copy = async () => {
    try {
        await navigator.clipboard.writeText(window.location.href);
        copied.value = true;
    } catch {
        window.prompt('Copy this link', window.location.href);
    }
};
</script>

<template>
    <Head :title="post.title" />
    <div class="wrap grid gap-10 py-10 lg:grid-cols-[1fr_18rem]">
        <article class="min-w-0">
            <Link href="/news" class="inline-flex items-center gap-1 font-semibold text-clay underline"><ArrowLeft class="size-4" />All news</Link>
            <p class="eyebrow mt-6">{{ post.category }} · {{ date(post.date) }}</p>
            <h1 class="mt-3 text-3xl md:text-5xl">{{ post.title }}</h1>
            <SmartImage :src="post.image" :alt="post.title" :icon="Newspaper" class="my-5 aspect-video rounded-2xl" />
            <RichText :text="post.body" class="text-lg" />
            <div class="flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm" @click="share"><MessageCircle class="size-4" />Share on WhatsApp</button>
                <button type="button" class="btn btn-line btn-sm" @click="copy"><Link2 class="size-4" />{{ copied ? 'Link copied' : 'Copy link' }}</button>
            </div>
        </article>
        <aside class="grid content-start gap-4">
            <AdSlot placement="sidebar" tall />
        </aside>
    </div>
    <Section v-if="more.length" title="You may also like" :icon="Newspaper" href="/news" link-text="More news" band>
        <div class="stagger"><PostCard v-for="p in more" :key="p.id" :post="p" /></div>
    </Section>
    <SubscribeBand title="Never miss a story" />
</template>
