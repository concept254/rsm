<script setup>
import { Link } from '@inertiajs/vue3';
import { Package, Plus } from '@lucide/vue';
import { addToBasket, money } from '@/lib';
import SmartImage from './SmartImage.vue';
import StoreBadge from './StoreBadge.vue';

defineProps({ product: Object });
</script>

<template>
    <article class="flex flex-col bg-white">
        <div class="relative">
            <Link :href="`/shop/${product.slug}`" class="block" tabindex="-1" aria-hidden="true">
                <SmartImage :src="product.image" :alt="product.name" :icon="Package" class="aspect-square" />
            </Link>
            <span v-if="product.current_price_cents < product.price_cents" class="tag">Special</span>
            <StoreBadge v-if="product.store" :store="product.store" class="absolute right-2 -bottom-5 size-12" />
        </div>
        <div class="flex grow flex-col px-1 pt-7 sm:px-3">
            <h3 class="text-base sm:text-lg"><Link :href="`/shop/${product.slug}`" class="hover:text-clay">{{ product.name }}</Link></h3>
            <Link v-if="product.store" :href="`/traders/${product.store.slug}`" class="mt-1 self-start text-sm text-quiet underline decoration-soft decoration-2 underline-offset-4 hover:decoration-sun">{{ product.store.name }}</Link>
            <div class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-3">
                <p class="font-bold">{{ money(product.current_price_cents) }}
                    <s v-if="product.current_price_cents < product.price_cents" class="ml-1 text-sm font-normal text-quiet">{{ money(product.price_cents) }}</s></p>
                <button v-if="product.stock" type="button" class="btn btn-sm !px-3.5" :aria-label="`Add ${product.name} to basket`" @click="addToBasket(product)"><Plus class="size-4" />Add</button>
                <span v-else class="text-sm font-bold text-quiet">Sold out</span>
            </div>
        </div>
    </article>
</template>
