<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Package, Plus, ShoppingBasket, Store } from '@lucide/vue';
import AdSlot from '@/Components/AdSlot.vue';
import ProductCard from '@/Components/ProductCard.vue';
import RichText from '@/Components/RichText.vue';
import Section from '@/Components/Section.vue';
import SmartImage from '@/Components/SmartImage.vue';
import { addToBasket, basket, money } from '@/lib';

defineProps({ product: Object, related: Array });
</script>

<template>
    <Head :title="product.name" />
    <div class="wrap grid gap-8 py-10 md:grid-cols-2">
        <SmartImage :src="product.image" :alt="product.name" :icon="Package" class="aspect-square rounded-2xl" />
        <div>
            <Link :href="`/traders/${product.store.slug}`" class="inline-flex items-center gap-1.5 font-semibold text-clay underline"><Store class="size-4" />{{ product.store.name }}</Link>
            <h1 class="mt-2 text-3xl md:text-4xl">{{ product.name }}</h1>
            <p class="mt-3 text-3xl font-bold">{{ money(product.current_price_cents) }}
                <s v-if="product.current_price_cents < product.price_cents" class="ml-2 text-lg font-normal text-quiet">{{ money(product.price_cents) }}</s></p>
            <p class="mt-1 text-quiet">{{ product.stock ? `${product.stock} available` : 'Sold out' }}, {{ product.category }}</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <button type="button" class="btn" :disabled="!product.stock" @click="addToBasket(product)"><Plus class="size-5" />Add to basket</button>
                <Link v-if="basket.items[product.id]" href="/basket" class="btn btn-line"><ShoppingBasket class="size-5" />View basket ({{ basket.items[product.id] }})</Link>
            </div>
            <p class="mt-4 border-l-4 border-sun bg-canvas p-3 text-sm">Collect from the trader on Sunday and pay at the stall.</p>
            <RichText :text="product.description" class="mt-5" />
        </div>
    </div>
    <Section v-if="related.length" title="More from this trader" :icon="Store">
        <div class="grid-products"><ProductCard v-for="p in related" :key="p.id" :product="p" /></div>
    </Section>
    <AdSlot placement="directory" />
</template>
