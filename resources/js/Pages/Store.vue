<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { siFacebook, siInstagram, siWhatsapp } from 'simple-icons';
import { Globe, Mail, Phone, Store } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import AdSlot from '@/Components/AdSlot.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PhotoGrid from '@/Components/PhotoGrid.vue';
import ProductCard from '@/Components/ProductCard.vue';
import RichText from '@/Components/RichText.vue';
import SmartImage from '@/Components/SmartImage.vue';
import SpecialCard from '@/Components/SpecialCard.vue';
import StoreBadge from '@/Components/StoreBadge.vue';

const props = defineProps({ store: Object, products: Array, specials: Array, photos: Array });
const tab = ref('products');
watch(() => props.store.id, () => (tab.value = 'products'));
const tabs = computed(() => [['products', `Products (${props.products.length})`], ['specials', `Specials (${props.specials.length})`], ['gallery', `Gallery (${props.photos.length})`], ['about', 'About']]);
const contacts = computed(() => {
    const s = props.store;
    return [
        s.phone && ['Call', `tel:${s.phone.replace(/\s/g, '')}`, Phone],
        s.email && ['Email', `mailto:${s.email}`, Mail],
        s.website && ['Website', s.website, Globe],
    ].filter(Boolean);
});
const social = computed(() => {
    const s = props.store;
    return [
        s.whatsapp && [siWhatsapp, `https://wa.me/${s.whatsapp.replace(/\D/g, '')}`],
        s.instagram && [siInstagram, s.instagram],
        s.facebook && [siFacebook, s.facebook],
    ].filter(Boolean);
});
</script>

<template>
    <Head :title="store.name" />
    <div class="lg:m-3 lg:mb-0"><SmartImage :src="store.cover" :alt="store.name" :icon="Store" class="h-52 md:h-96" /></div>
    <div class="wrap">
        <div class="on-dark relative z-10 -mt-12 flex flex-col gap-5 bg-deep p-5 text-white sm:p-8 md:flex-row md:items-center">
            <StoreBadge :store="store" class="size-24" />
            <div class="min-w-0 grow">
                <Link :href="`/traders?category=${encodeURIComponent(store.category)}`" class="text-xs font-bold tracking-[0.24em] text-sun uppercase hover:underline">{{ store.category }}</Link>
                <h1 class="mt-2 text-2xl uppercase [overflow-wrap:anywhere] md:text-4xl">{{ store.name }}</h1>
                <p v-if="store.tagline" class="mt-2 text-white/85">{{ store.tagline }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a v-for="[name, href, icon] in contacts" :key="name" :href="href" class="btn btn-sm !bg-white !text-deep hover:!bg-sun" :target="href.startsWith('http') ? '_blank' : undefined" rel="noopener"><component :is="icon" class="size-4" />{{ name }}</a>
                <a v-for="[icon, href] in social" :key="icon.title" :href="href" target="_blank" rel="noopener" :aria-label="`${icon.title} (opens in a new tab)`" class="grid size-10 place-items-center rounded-full bg-white/10 hover:bg-sun hover:text-deep">
                    <svg viewBox="0 0 24 24" class="size-4" fill="currentColor" aria-hidden="true"><path :d="icon.path" /></svg>
                </a>
            </div>
        </div>
        <div class="scroll-x mt-6 flex gap-1 border-b border-ink/15" role="tablist">
            <button v-for="[key, name] in tabs" :key="key" type="button" role="tab" :aria-selected="tab === key" class="-mb-px border-b-4 px-4 py-3 text-xs font-bold tracking-[0.16em] whitespace-nowrap uppercase"
                :class="tab === key ? 'border-sun text-ink' : 'border-transparent text-quiet hover:text-ink'" @click="tab = key">{{ name }}</button>
        </div>
        <div class="py-8" role="tabpanel">
            <template v-if="tab === 'products'">
                <div v-if="products.length" class="grid-products"><ProductCard v-for="p in products" :key="p.id" :product="p" /></div>
                <EmptyState v-else text="This trader has not listed products yet. Visit the stall on Sunday." />
            </template>
            <template v-else-if="tab === 'specials'">
                <div v-if="specials.length" class="grid-cards"><SpecialCard v-for="s in specials" :key="s.id" :special="s" /></div>
                <EmptyState v-else text="No specials are running at the moment." />
            </template>
            <template v-else-if="tab === 'gallery'">
                <PhotoGrid v-if="photos.length" :photos="photos" />
                <EmptyState v-else text="No photos yet." />
            </template>
            <template v-else>
                <RichText v-if="store.about" :text="store.about" />
                <EmptyState v-else text="This trader has not added a story yet." />
            </template>
        </div>
    </div>
    <AdSlot placement="directory" />
</template>
